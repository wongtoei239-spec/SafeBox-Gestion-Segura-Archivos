<?php

require_once 'GestorArchivos.php';

$gestor = new GestorArchivos(__DIR__ . '/uploads');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!isset($_FILES['archivo'])) {
    header('Location: index.php?mensaje=' . urlencode('No se recibió ningún archivo.') . '&tipo=error');
    exit;
}

$resultado = $gestor->subir($_FILES['archivo']);

$tipo = $resultado['estado'] ? 'ok' : 'error';

header('Location: index.php?mensaje=' . urlencode($resultado['mensaje']) . '&tipo=' . $tipo);
exit;