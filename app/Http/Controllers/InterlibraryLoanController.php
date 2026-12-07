<?php

namespace App\Http\Controllers;

use App\Models\ExternalLibrary;
use App\Models\InterlibraryLoan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InterlibraryLoanController extends Controller
{
    // Muestra las solicitudes de préstamos interbibliotecarios.
    public function index(Request $request)
    {
        // Obtiene los préstamos junto con la información del usuario y la biblioteca externa.
        $query = InterlibraryLoan::with(['user', 'externalLibrary'])->latest();

        // Comprueba si el usuario autenticado tiene el rol de administrador.
        $isAdmin = $request->user()->roles()
            ->whereRaw('LOWER(name) IN (?, ?)', ['admin', 'administrador'])
            ->exists();

        // Si no es administrador, limita los resultados a sus propias solicitudes.
        if (!$isAdmin) {
            $query->where('user_id', $request->user()->id);
        }

        // Obtiene los préstamos y los organiza en páginas de 15 registros.
        $loans = $query->paginate(15);

        // Envía los préstamos y el estado de administrador a la vista.
        return view('interlibrary_loans.index', compact('loans', 'isAdmin'));
    }

    // Muestra el formulario para solicitar un préstamo interbibliotecario.
    public function create()
    {
        // Obtiene únicamente las bibliotecas externas que se encuentran activas.
        $libraries = ExternalLibrary::where('active', true)
            ->orderBy('name')
            ->get();

        // Envía las bibliotecas disponibles al formulario.
        return view('interlibrary_loans.create', compact('libraries'));
    }

    // Registra una nueva solicitud de préstamo interbibliotecario.
    public function store(Request $request)
    {
        // Valida los datos ingresados y comprueba que la biblioteca exista.
        $data = $request->validate([
            'external_library_id' => [
                'required',
                'exists:external_libraries,id',
            ],
            'book_title' => ['required', 'string', 'max:200'],
            'author' => ['nullable', 'string', 'max:150'],
            'isbn' => ['nullable', 'string', 'max:30'],
            'reason' => ['nullable', 'string', 'max:2000'],
        ]);

        // Comprueba que la biblioteca seleccionada esté activa.
        $libraryIsActive = ExternalLibrary::whereKey($data['external_library_id'])
            ->where('active', true)
            ->exists();

        // Impide registrar solicitudes dirigidas a bibliotecas inactivas.
        if (!$libraryIsActive) {
            return back()
                ->withErrors(['external_library_id' => 'La biblioteca seleccionada no está activa.'])
                ->withInput();
        }

        // Asigna automáticamente el usuario autenticado como solicitante.
        $data['user_id'] = $request->user()->id;

        // Registra la fecha actual como fecha de solicitud.
        $data['request_date'] = now()->toDateString();

        // Establece el estado inicial de la solicitud como pendiente.
        $data['status'] = 'pendiente';

        // Guarda la solicitud de préstamo en la base de datos.
        InterlibraryLoan::create($data);

        // Redirige al listado mostrando un mensaje de confirmación.
        return redirect()
            ->route('interlibrary-loans.index')
            ->with('success', 'Solicitud de préstamo interbibliotecario enviada correctamente.');
    }

    // Actualiza el estado y los datos administrativos de una solicitud de préstamo.
    public function update(Request $request, InterlibraryLoan $interlibraryLoan)
    {
        // Valida el estado, las fechas del préstamo y las observaciones administrativas.
        $data = $request->validate([
            'status' => [
                'required',
                Rule::in(['pendiente', 'aprobada', 'rechazada', 'recibida', 'devuelta']),
            ],
            'loan_date' => ['nullable', 'date'],
            'return_date' => ['nullable', 'date', 'after_or_equal:loan_date'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        // Guarda los cambios realizados en la solicitud de préstamo.
        $interlibraryLoan->update($data);

        // Regresa a la página anterior mostrando un mensaje de actualización exitosa.
        return back()->with('success', 'Solicitud de préstamo actualizada correctamente.');
    }
}