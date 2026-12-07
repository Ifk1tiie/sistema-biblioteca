<?php

namespace App\Http\Requests;

use App\Services\ImageService;
use Illuminate\Foundation\Http\FormRequest;

// Clase encargada de validar los datos enviados al crear o actualizar un libro.
class BookRequest extends FormRequest
{
    // Determina si el usuario está autorizado para realizar la solicitud.
    public function authorize(): bool
    {
        // El permiso ya lo valida el middleware "permission:gestionar_libros" en las rutas.
        return true;
    }

    // Define las reglas de validación para cada campo del formulario.
    public function rules(): array
    {
        return [
            // El título es obligatorio, debe ser texto y no superar los 255 caracteres.
            'title'        => ['required', 'string', 'max:255'],

            // El autor es obligatorio y debe ser texto de máximo 255 caracteres.
            'author'       => ['required', 'string', 'max:255'],

            // La descripción es opcional y puede contener hasta 2000 caracteres.
            'description'  => ['nullable', 'string', 'max:2000'],

            // El costo es obligatorio, debe ser numérico y estar dentro del rango permitido.
            'cost'         => ['required', 'numeric', 'min:0', 'max:99999.99'],

            // Verifica que se seleccione una categoría existente en la base de datos.
            'category_id'  => ['required', 'integer', 'exists:categories,id'],

            // La cantidad de ejemplares debe ser un número entero entre 1 y 9999.
            'total_copies' => ['required', 'integer', 'min:1', 'max:9999'],

            // Reglas para validar la imagen del libro, si se proporciona.
            'image'        => [
                'nullable', // Permite enviar el formulario sin adjuntar una imagen.
                'file', // Comprueba que el archivo enviado sea válido.
                'image', // Verifica que el archivo sea una imagen.
                'mimes:jpg,jpeg,png,webp', // Limita los formatos de imagen permitidos.
                'max:2048', // KB: establece un tamaño máximo de 2 MB.
            ],
        ];
    }

    // Asigna nombres en español a los campos para mostrarlos en los mensajes de error.
    public function attributes(): array
    {
        return [
            'title'        => 'título',
            'author'       => 'autor',
            'description'  => 'descripción',
            'cost'         => 'costo',
            'category_id'  => 'categoría',
            'total_copies' => 'cantidad de ejemplares',
            'image'        => 'imagen',
        ];
    }

    // Define los mensajes personalizados que se mostrarán cuando falle una validación.
    public function messages(): array
    {
        return [
            'required'        => 'El campo :attribute es obligatorio.',
            'max.string'      => 'El campo :attribute no puede superar :max caracteres.',
            'numeric'         => 'El campo :attribute debe ser un número.',
            'integer'         => 'El campo :attribute debe ser un número entero.',
            'min.numeric'     => 'El campo :attribute debe ser como mínimo :min.',
            'max.numeric'     => 'El campo :attribute no puede ser mayor que :max.',
            'category_id.exists' => 'La categoría seleccionada no es válida.',
            'image.image'     => 'El archivo debe ser una imagen válida.',
            'image.mimes'     => 'La imagen debe ser JPG, PNG o WEBP.',
            'image.max'       => 'La imagen no puede pesar más de 2 MB.',
            'image.uploaded'  => 'No se pudo subir la imagen (revisa el tamaño máximo permitido).',
        ];
    }
}