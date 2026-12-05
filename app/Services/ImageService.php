<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Guarda la imagen original y genera su miniatura (thumbnail).
 *
 * - Valida el tipo REAL del archivo (por su contenido), no solo la extensión.
 * - Renombra el archivo con un UUID y una extensión fija según el tipo detectado.
 * - Guarda en el disco "public": storage/app/public/books y storage/app/public/thumbnails.
 */
class ImageService
{
    /** MIME permitido => extensión con la que se guarda. */
    public const ALLOWED = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    public const THUMB_MAX_WIDTH = 300;
    public const THUMB_MAX_HEIGHT = 400;

    private const DISK = 'public';

    /**
     * @return array{image_name:string,image_path:string,thumbnail_name:string,thumbnail_path:string}
     */
    public function store(UploadedFile $file): array
    {
        $mime = $this->detectMime($file);
        $extension = self::ALLOWED[$mime];
        $name = Str::uuid()->toString().'.'.$extension;

        $thumbnail = $this->makeThumbnail($file->getRealPath(), $mime);

        $imagePath = $file->storeAs('books', $name, self::DISK);

        if ($imagePath === false) {
            throw new RuntimeException('No se pudo guardar la imagen.');
        }

        $thumbPath = 'thumbnails/'.$name;

        if (! Storage::disk(self::DISK)->put($thumbPath, $thumbnail)) {
            Storage::disk(self::DISK)->delete($imagePath);
            throw new RuntimeException('No se pudo guardar la miniatura.');
        }

        return [
            'image_name'     => $name,
            'image_path'     => $imagePath,
            'thumbnail_name' => $name,
            'thumbnail_path' => $thumbPath,
        ];
    }

    public function delete(?string ...$paths): void
    {
        foreach (array_filter($paths) as $path) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    /** Detecta el MIME leyendo el contenido del archivo y comprueba que sea una imagen válida. */
    private function detectMime(UploadedFile $file): string
    {
        $path = $file->getRealPath();
        $info = $path ? @getimagesize($path) : false;
        $mime = $info['mime'] ?? null;

        if (! $mime || ! isset(self::ALLOWED[$mime])) {
            throw new RuntimeException('El archivo no es una imagen válida (solo JPG, PNG o WEBP).');
        }

        return $mime;
    }

    /** Crea la miniatura con GD, conservando la proporción. Devuelve el binario. */
    private function makeThumbnail(string $sourcePath, string $mime): string
    {
        if (! extension_loaded('gd')) {
            throw new RuntimeException('La extensión GD de PHP no está habilitada.');
        }

        $source = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($sourcePath),
            'image/png'  => @imagecreatefrompng($sourcePath),
            'image/webp' => @imagecreatefromwebp($sourcePath),
        };

        if (! $source) {
            throw new RuntimeException('No se pudo procesar la imagen.');
        }

        $width = imagesx($source);
        $height = imagesy($source);

        $ratio = min(self::THUMB_MAX_WIDTH / $width, self::THUMB_MAX_HEIGHT / $height, 1);
        $newWidth = max(1, (int) round($width * $ratio));
        $newHeight = max(1, (int) round($height * $ratio));

        $thumb = imagecreatetruecolor($newWidth, $newHeight);

        // Conserva la transparencia en PNG/WEBP.
        if ($mime !== 'image/jpeg') {
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);
            imagefill($thumb, 0, 0, imagecolorallocatealpha($thumb, 0, 0, 0, 127));
        }

        imagecopyresampled($thumb, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        ob_start();
        match ($mime) {
            'image/jpeg' => imagejpeg($thumb, null, 85),
            'image/png'  => imagepng($thumb),
            'image/webp' => imagewebp($thumb, null, 85),
        };
        $binary = (string) ob_get_clean();

        imagedestroy($source);
        imagedestroy($thumb);

        return $binary;
    }
}