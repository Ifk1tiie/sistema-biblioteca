<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
{
    public function authorize(): bool
    {
        // El permiso ya lo valida el middleware "permission:gestionar_libros" en las rutas.
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'cost' => ['required', 'numeric', 'min:0', 'max:99999.99'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'total_copies' => ['required', 'integer', 'min:1', 'max:9999'],
            'image' => [
                'nullable',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'dimensions:max_width=4096,max_height=4096',
                'max:2048', // KB
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'título',
            'author' => 'autor',
            'description' => 'descripción',
            'cost' => 'costo',
            'category_id' => 'categoría',
            'total_copies' => 'cantidad de ejemplares',
            'image' => 'imagen',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'max.string' => 'El campo :attribute no puede superar :max caracteres.',
            'numeric' => 'El campo :attribute debe ser un número.',
            'integer' => 'El campo :attribute debe ser un número entero.',
            'min.numeric' => 'El campo :attribute debe ser como mínimo :min.',
            'max.numeric' => 'El campo :attribute no puede ser mayor que :max.',
            'category_id.exists' => 'La categoría seleccionada no es válida.',
            'image.image' => 'El archivo debe ser una imagen válida.',
            'image.mimes' => 'La imagen debe ser JPG, PNG o WEBP.',
            'image.dimensions' => 'La portada admite hasta 4096 × 4096 píxeles.',
            'image.max' => 'La imagen no puede pesar más de 2 MB.',
            'image.uploaded' => 'No se pudo subir la imagen (revisa el tamaño máximo permitido).',
        ];
    }
}
