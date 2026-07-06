<?php

require_once 'GestorArchivos.php';

$gestor = new GestorArchivos(__DIR__ . '/uploads');

if (!isset($_GET['archivo'])) {
    header('Location: index.php?mensaje=' . urlencode('No se recibió el nombre del archivo.') . '&tipo=error');
    exit;
}

$nombre = $_GET['archivo'];
$ruta = $gestor->obtenerRutaSegura($nombre);

if ($ruta === null) {
    header('Location: index.php?mensaje=' . urlencode('El archivo solicitado no existe o no es válido.') . '&tipo=error');
    exit;
}

$tipoMime = mime_content_type($ruta);

header('Content-Description: File Transfer');
header('Content-Type: ' . $tipoMime);
header('Content-Disposition: attachment; filename="' . basename($ruta) . '"');
header('Content-Length: ' . filesize($ruta));
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: public');

readfile($ruta);
exit;