<?php

namespace App\\Http\\Controllers;

use App\\Models\\BookRequest;
use Illuminate\\Http\\Request;
use Illuminate\\Validation\\Rule;

class BookRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = BookRequest::with('user')->latest();
        if (!$request->user()->roles()->whereRaw('LOWER(name) IN (?, ?)', ['admin', 'administrador'])->exists()) {
            $query->where('user_id', $request->user()->id);
        }
        $requests = $query->paginate(15);
        return view('book_requests.index', compact('requests'));
    }

    public function create() { return view('book_requests.create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'author' => ['nullable', 'string', 'max:150'],
            'subject' => ['nullable', 'string', 'max:150'],
            'reason' => ['nullable', 'string', 'max:2000'],
        ]);
        $request->user()->bookRequests()->create($data);
        return redirect()->route('book-requests.index')->with('success', 'Solicitud enviada correctamente.');
    }

    public function update(Request $request, BookRequest $bookRequest)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['pendiente', 'aprobada', 'rechazada', 'comprado'])],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);
        $bookRequest->update($data);
        return back()->with('success', 'Solicitud actualizada.');
    }
}
