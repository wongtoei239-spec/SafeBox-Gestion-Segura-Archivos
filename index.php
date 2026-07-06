<?php

require_once 'GestorArchivos.php';

$gestor = new GestorArchivos(__DIR__ . '/uploads');
$archivos = $gestor->listar();

$mensaje = $_GET['mensaje'] ?? '';
$tipoMensaje = $_GET['tipo'] ?? '';

function formatoTamano(int $bytes): string
{
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    }

    if ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    }

    return $bytes . ' bytes';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SafeBox - Gestión Segura de Archivos</title>

    <script src="https://kit.fontawesome.com/c1bee11960.js" crossorigin="anonymous"></script>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header>
        <div class="contenedor">
            <h1><i class="fa-solid fa-shield-halved"></i> SafeBox</h1>
            <p>Gestión segura de archivos</p>

            <nav aria-label="Navegación principal">
                <a href="index.php">
                    <i class="fa-solid fa-house"></i> Inicio
                </a>

                <a href="#subir">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Subir archivo
                </a>

                <a href="#archivos">
                    <i class="fa-solid fa-folder-open"></i> Mis archivos
                </a>
            </nav>
        </div>
    </header>

    <main class="contenedor">
        <?php if ($mensaje !== ''): ?>
            <div class="mensaje <?= $tipoMensaje === 'ok' ? 'mensaje-exito' : 'mensaje-error' ?>">
                <i class="fa-solid <?= $tipoMensaje === 'ok' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
                <?= htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <section id="subir" class="tarjeta">
            <h2><i class="fa-solid fa-cloud-arrow-up"></i> Subir archivo</h2>

            <p>
                Puedes subir documentos PDF o imágenes JPG y PNG.
                El tamaño máximo permitido es de 5 MB.
            </p>

            <form action="subir.php" method="post" enctype="multipart/form-data">
                <label for="archivo">
                    <i class="fa-solid fa-paperclip"></i> Selecciona un archivo
                </label>

                <input
                    type="file"
                    id="archivo"
                    name="archivo"
                    accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                    required
                >

                <p id="informacionArchivo" class="informacion-archivo"></p>

                <button type="submit">
                    <i class="fa-solid fa-upload"></i> Subir archivo
                </button>
            </form>
        </section>

        <section id="archivos" class="tarjeta">
            <h2><i class="fa-solid fa-folder-open"></i> Archivos subidos</h2>

            <?php if (count($archivos) === 0): ?>
                <p class="sin-archivos">
                    <i class="fa-regular fa-folder-open"></i><br>
                    Todavía no hay archivos subidos.
                </p>
            <?php else: ?>
                <div class="tabla-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Tamaño</th>
                                <th>Fecha de subida</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($archivos as $archivo): ?>
                                <tr>
                                    <td>
                                        <i class="fa-solid fa-file"></i>
                                        <?= htmlspecialchars($archivo['nombre'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td><?= formatoTamano($archivo['tamano']) ?></td>

                                    <td><?= date('d/m/Y H:i', $archivo['fecha']) ?></td>

                                    <td class="acciones">
                                        <a
                                            class="boton-descargar"
                                            href="descargar.php?archivo=<?= urlencode($archivo['nombre']) ?>"
                                        >
                                            <i class="fa-solid fa-download"></i> Descargar
                                        </a>

                                        <form action="eliminar.php" method="post" class="form-eliminar">
                                            <input
                                                type="hidden"
                                                name="archivo"
                                                value="<?= htmlspecialchars($archivo['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="boton-eliminar"
                                                onclick="return confirm('¿Seguro que deseas eliminar este archivo?');"
                                            >
                                                <i class="fa-solid fa-trash"></i> Eliminar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <div class="contenedor">
            <p>
                <i class="fa-solid fa-lock"></i>
                SafeBox - Módulo de Gestión Segura de Archivos
            </p>
        </div>
    </footer>

    <script src="js/app.js"></script>
</body>
</html>