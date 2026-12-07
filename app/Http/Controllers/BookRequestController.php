<?php

namespace App\Http\Controllers;

use App\Models\BookRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookRequestController extends Controller
{
    // Muestra las solicitudes de libros registradas en el sistema.
    public function index(Request $request)
    {
        // Obtiene las solicitudes junto con la información del usuario y las ordena de la más reciente a la más antigua.
        $query = BookRequest::with('user')->latest();

        // Comprueba si el usuario tiene permisos de administrador.
        if (!$request->user()->roles()->whereRaw('LOWER(name) IN (?, ?)', ['admin', 'administrador'])->exists()) {
            // Si no es administrador, solamente muestra sus propias solicitudes.
            $query->where('user_id', $request->user()->id);
        }

        // Obtiene las solicitudes paginadas, mostrando 15 registros por página.
        $requests = $query->paginate(15);

        // Envía las solicitudes a la vista correspondiente.
        return view('book_requests.index', compact('requests'));
    }

    // Muestra el formulario para crear una nueva solicitud de libro.
    public function create() { return view('book_requests.create'); }

    // Registra una nueva solicitud de libro realizada por el usuario.
    public function store(Request $request)
    {
        // Valida los datos ingresados en el formulario de solicitud.
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'author' => ['nullable', 'string', 'max:150'],
            'subject' => ['nullable', 'string', 'max:150'],
            'reason' => ['nullable', 'string', 'max:2000'],
        ]);

        // Guarda la solicitud y la relaciona automáticamente con el usuario autenticado.
        $request->user()->bookRequests()->create($data);

        // Redirige al listado de solicitudes mostrando un mensaje de confirmación.
        return redirect()->route('book-requests.index')->with('success', 'Solicitud enviada correctamente.');
    }

    // Permite actualizar el estado y las observaciones de una solicitud de libro.
    public function update(Request $request, BookRequest $bookRequest)
    {
        // Valida que el estado seleccionado sea uno de los permitidos y que las observaciones cumplan el límite establecido.
        $data = $request->validate([
            'status' => ['required', Rule::in(['pendiente', 'aprobada', 'rechazada', 'comprado'])],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        // Actualiza la solicitud con el nuevo estado y las observaciones administrativas.
        $bookRequest->update($data);

        // Regresa a la página anterior mostrando un mensaje de actualización exitosa.
        return back()->with('success', 'Solicitud actualizada.');
    }
}