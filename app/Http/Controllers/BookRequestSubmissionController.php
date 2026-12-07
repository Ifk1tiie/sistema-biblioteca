<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookSubmissionRequest;
use App\Models\Book;
use App\Models\BookRequestSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookRequestSubmissionController extends Controller
{
    public function index(Request $request): View
    {
        return $this->listing($request, false);
    }

    public function manage(Request $request): View
    {
        return $this->listing($request, true);
    }

    public function create(Request $request): View
    {
        $data = $request->validate(['book_id' => ['nullable', 'integer']]);

        return view('book-submissions.create', [
            'books' => Book::where('available_copies', '<=', 0)->orderBy('title')->orderBy('id')->get(['id', 'title', 'author']),
            'selectedBook' => $data['book_id'] ?? null,
        ]);
    }

    public function store(StoreBookSubmissionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $bookId = $data['book_id'] ?? null;

        if ($bookId !== null) {
            $book = Book::find($bookId);
            if (! $book) {
                throw ValidationException::withMessages(['book_id' => 'El libro seleccionado ya no está en el catálogo.']);
            }
        } else {
            $book = Book::whereRaw('LOWER(title) = LOWER(?) AND LOWER(author) = LOWER(?)', [$data['title'], $data['author']])
                ->orderByDesc('available_copies')->orderBy('id')->first();
        }

        if ($book?->isAvailable()) {
            throw ValidationException::withMessages(['book_id' => 'Ese libro tiene ejemplares disponibles. Puedes reservarlo desde el catálogo.']);
        }

        $request->user()->bookSubmissions()->create([
            'book_id' => $book?->id,
            'title' => $book?->title ?? $data['title'],
            'author' => $book?->author ?? $data['author'],
            'reason' => $data['reason'],
        ]);

        return redirect()->route('book-submissions.index')->with('success', 'Solicitud registrada.');
    }

    public function review(Request $request, BookRequestSubmission $submission): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(['approved', 'rejected'])]]);
        $changed = BookRequestSubmission::whereKey($submission->id)->where('status', 'pending')->update([
            'status' => $data['status'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        if ($changed !== 1) {
            throw ValidationException::withMessages(['status' => 'Esta solicitud ya fue resuelta.']);
        }

        return redirect()->route('book-submissions.manage')->with('success', 'Decisión registrada.');
    }

    private function listing(Request $request, bool $management): View
    {
        $status = $request->validate(['status' => ['nullable', Rule::in(array_keys(BookRequestSubmission::STATUSES))]])['status'] ?? null;
        $query = $management ? BookRequestSubmission::with('user') : $request->user()->bookSubmissions();

        return view('book-submissions.index', [
            'submissions' => $query->when($status, fn ($query) => $query->where('status', $status))
                ->latest()->orderByDesc('id')->paginate(15)->withQueryString(),
            'management' => $management,
            'status' => $status,
            'statuses' => BookRequestSubmission::STATUSES,
        ]);
    }
}
