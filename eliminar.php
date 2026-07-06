<?php

require_once 'GestorArchivos.php';

$gestor = new GestorArchivos(__DIR__ . '/uploads');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!isset($_POST['archivo'])) {
    header('Location: index.php?mensaje=' . urlencode('No se recibió el nombre del archivo.') . '&tipo=error');
    exit;
}

$resultado = $gestor->eliminar($_POST['archivo']);

$tipo = $resultado['estado'] ? 'ok' : 'error';

header('Location: index.php?mensaje=' . urlencode($resultado['mensaje']) . '&tipo=' . $tipo);
exit;