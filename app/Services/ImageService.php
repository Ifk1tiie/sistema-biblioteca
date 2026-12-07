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
// Servicio encargado de almacenar, procesar y eliminar imágenes de los libros.
class ImageService
{
    /** MIME permitido => extensión con la que se guarda. */
    // Define los formatos de imagen permitidos y la extensión que corresponde a cada uno.
    public const ALLOWED = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    // Establece el ancho máximo de las miniaturas en píxeles.
    public const THUMB_MAX_WIDTH = 300;

    // Establece la altura máxima de las miniaturas en píxeles.
    public const THUMB_MAX_HEIGHT = 400;

    // Define el disco de almacenamiento donde se guardarán las imágenes.
    private const DISK = 'public';

    /**
     * @return array{image_name:string,image_path:string,thumbnail_name:string,thumbnail_path:string}
     */
    // Almacena la imagen original, genera su miniatura y devuelve sus nombres y rutas.
    public function store(UploadedFile $file): array
    {
        // Detecta el tipo MIME real del archivo para comprobar que sea un formato permitido.
        $mime = $this->detectMime($file);

        // Obtiene la extensión correspondiente al tipo MIME detectado.
        $extension = self::ALLOWED[$mime];

        // Genera un nombre único utilizando un UUID y la extensión correspondiente.
        $name = Str::uuid()->toString().'.'.$extension;

        // Genera la miniatura a partir del archivo original.
        $thumbnail = $this->makeThumbnail($file->getRealPath(), $mime);

        // Guarda la imagen original en la carpeta books del disco público.
        $imagePath = $file->storeAs('books', $name, self::DISK);

        // Comprueba si la imagen original se guardó correctamente.
        if ($imagePath === false) {
            throw new RuntimeException('No se pudo guardar la imagen.');
        }

        // Define la ruta donde se almacenará la miniatura.
        $thumbPath = 'thumbnails/'.$name;

        // Guarda el contenido de la miniatura en el disco público.
        if (! Storage::disk(self::DISK)->put($thumbPath, $thumbnail)) {
            // Elimina la imagen original si no se pudo guardar la miniatura.
            Storage::disk(self::DISK)->delete($imagePath);

            // Informa que ocurrió un error al guardar la miniatura.
            throw new RuntimeException('No se pudo guardar la miniatura.');
        }

        // Devuelve los nombres y las rutas de la imagen original y su miniatura.
        return [
            'image_name'     => $name,
            'image_path'     => $imagePath,
            'thumbnail_name' => $name,
            'thumbnail_path' => $thumbPath,
        ];
    }

    // Elimina los archivos indicados del disco público, si sus rutas existen.
    public function delete(?string ...$paths): void
    {
        // Filtra los valores vacíos y elimina cada archivo de almacenamiento.
        foreach (array_filter($paths) as $path) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    /** Detecta el MIME leyendo el contenido del archivo y comprueba que sea una imagen válida. */
    // Identifica el formato real de la imagen y verifica que esté permitido.
    private function detectMime(UploadedFile $file): string
    {
        // Obtiene la ruta temporal del archivo subido.
        $path = $file->getRealPath();

        // Lee las características del archivo para identificar su tipo MIME.
        $info = $path ? @getimagesize($path) : false;
        $mime = $info['mime'] ?? null;

        // Rechaza los archivos que no sean imágenes válidas o tengan un formato no permitido.
        if (! $mime || ! isset(self::ALLOWED[$mime])) {
            throw new RuntimeException('El archivo no es una imagen válida (solo JPG, PNG o WEBP).');
        }

        // Devuelve el tipo MIME detectado.
        return $mime;
    }

    /** Crea la miniatura con GD, conservando la proporción. Devuelve el binario. */
    // Genera una versión reducida de la imagen original sin deformar sus proporciones.
    private function makeThumbnail(string $sourcePath, string $mime): string
    {
        // Comprueba que la extensión GD de PHP esté disponible para procesar imágenes.
        if (! extension_loaded('gd')) {
            throw new RuntimeException('La extensión GD de PHP no está habilitada.');
        }

        // Carga la imagen utilizando la función correspondiente a su formato.
        $source = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($sourcePath),
            'image/png'  => @imagecreatefrompng($sourcePath),
            'image/webp' => @imagecreatefromwebp($sourcePath),
        };

        // Verifica que la imagen se haya cargado correctamente.
        if (! $source) {
            throw new RuntimeException('No se pudo procesar la imagen.');
        }

        // Obtiene las dimensiones originales de la imagen.
        $width = imagesx($source);
        $height = imagesy($source);

        // Calcula el factor de reducción para respetar las dimensiones máximas sin ampliar la imagen.
        $ratio = min(self::THUMB_MAX_WIDTH / $width, self::THUMB_MAX_HEIGHT / $height, 1);

        // Calcula el nuevo ancho y garantiza que tenga al menos un píxel.
        $newWidth = max(1, (int) round($width * $ratio));

        // Calcula la nueva altura y garantiza que tenga al menos un píxel.
        $newHeight = max(1, (int) round($height * $ratio));

        // Crea una nueva imagen con las dimensiones calculadas.
        $thumb = imagecreatetruecolor($newWidth, $newHeight);

        // Conserva la transparencia en PNG/WEBP.
        if ($mime !== 'image/jpeg') {
            // Desactiva la combinación automática de colores para conservar la transparencia.
            imagealphablending($thumb, false);

            // Habilita el almacenamiento del canal alfa.
            imagesavealpha($thumb, true);

            // Rellena la miniatura con un fondo completamente transparente.
            imagefill($thumb, 0, 0, imagecolorallocatealpha($thumb, 0, 0, 0, 127));
        }

        // Redimensiona la imagen original y la copia en la miniatura conservando sus proporciones.
        imagecopyresampled($thumb, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        // Inicia un búfer para capturar el contenido binario de la miniatura.
        ob_start();

        // Genera la miniatura en el mismo formato de la imagen original.
        match ($mime) {
            'image/jpeg' => imagejpeg($thumb, null, 85),
            'image/png'  => imagepng($thumb),
            'image/webp' => imagewebp($thumb, null, 85),
        };

        // Obtiene el contenido generado y lo almacena como una cadena binaria.
        $binary = (string) ob_get_clean();

        // Libera la memoria utilizada por la imagen original.
        imagedestroy($source);

        // Libera la memoria utilizada por la miniatura.
        imagedestroy($thumb);

        // Devuelve el contenido binario de la miniatura para su almacenamiento.
        return $binary;
    }
}