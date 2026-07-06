<?php

class GestorArchivos
{
    private string $directorio;
    private int $tamanoMaximo = 5242880;

    private array $tiposPermitidos = [
        'application/pdf' => 'pdf',
        'image/jpeg' => 'jpg',
        'image/png' => 'png'
    ];

    public function __construct(string $directorio)
    {
        $this->directorio = rtrim($directorio, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

        if (!is_dir($this->directorio)) {
            mkdir($this->directorio, 0755, true);
        }
    }

    public function subir(array $archivo): array
    {
        if (!isset($archivo['error']) || is_array($archivo['error'])) {
            return [
                'estado' => false,
                'mensaje' => 'No se pudo procesar el archivo enviado.'
            ];
        }

        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            return [
                'estado' => false,
                'mensaje' => 'Ocurrió un error durante la subida.'
            ];
        }

        if ($archivo['size'] > $this->tamanoMaximo) {
            return [
                'estado' => false,
                'mensaje' => 'El archivo supera el tamaño máximo permitido de 5 MB.'
            ];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $tipoMime = $finfo->file($archivo['tmp_name']);

        if (!array_key_exists($tipoMime, $this->tiposPermitidos)) {
            return [
                'estado' => false,
                'mensaje' => 'Solo se permiten archivos PDF, JPG y PNG.'
            ];
        }

        $extensionOriginal = strtolower(pathinfo($archivo['name'], PATHINFO_EXTENSION));
        $extensionPermitida = $this->tiposPermitidos[$tipoMime];

        if ($extensionOriginal !== $extensionPermitida) {
            return [
                'estado' => false,
                'mensaje' => 'La extensión del archivo no coincide con su tipo permitido.'
            ];
        }

        $nuevoNombre = bin2hex(random_bytes(16)) . '.' . $extensionPermitida;
        $rutaDestino = $this->directorio . $nuevoNombre;

        if (!move_uploaded_file($archivo['tmp_name'], $rutaDestino)) {
            return [
                'estado' => false,
                'mensaje' => 'No se pudo guardar el archivo en el servidor.'
            ];
        }

        return [
            'estado' => true,
            'mensaje' => 'Archivo subido correctamente.'
        ];
    }

    public function listar(): array
    {
        $archivos = [];

        if (!is_dir($this->directorio)) {
            return $archivos;
        }

        $elementos = scandir($this->directorio);

        foreach ($elementos as $archivo) {
            if ($archivo === '.' || $archivo === '..' || $archivo === '.htaccess') {
                continue;
            }

            $ruta = $this->directorio . $archivo;

            if (is_file($ruta)) {
                $archivos[] = [
                    'nombre' => $archivo,
                    'tamano' => filesize($ruta),
                    'fecha' => filemtime($ruta)
                ];
            }
        }

        usort($archivos, function ($a, $b) {
            return $b['fecha'] <=> $a['fecha'];
        });

        return $archivos;
    }

    public function eliminar(string $nombre): array
    {
        $nombreSeguro = basename($nombre);

        if ($nombreSeguro !== $nombre) {
            return [
                'estado' => false,
                'mensaje' => 'Nombre de archivo no válido.'
            ];
        }

        $ruta = $this->directorio . $nombreSeguro;

        if (!is_file($ruta)) {
            return [
                'estado' => false,
                'mensaje' => 'El archivo no existe.'
            ];
        }

        if (!unlink($ruta)) {
            return [
                'estado' => false,
                'mensaje' => 'No se pudo eliminar el archivo.'
            ];
        }

        return [
            'estado' => true,
            'mensaje' => 'Archivo eliminado correctamente.'
        ];
    }

    public function obtenerRutaSegura(string $nombre): ?string
    {
        $nombreSeguro = basename($nombre);

        if ($nombreSeguro !== $nombre) {
            return null;
        }

        $ruta = $this->directorio . $nombreSeguro;

        return is_file($ruta) ? $ruta : null;
    }
}