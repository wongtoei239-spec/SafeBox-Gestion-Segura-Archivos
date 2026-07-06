# SafeBox

SafeBox es un módulo web para subir, visualizar, descargar y eliminar archivos de forma segura, lo desarrollé con PHP aplicando Programación Orientada a Objetos.

## Funcionalidades

- Permite subir archivos PDF, JPG y PNG.
- Limita el tamaño máximo de los archivos a 5 MB.
- Muestra un listado de los archivos subidos.
- Presenta el nombre, tamaño y fecha de subida.
- Permite descargar archivos mediante una ruta controlada.
- Permite eliminar archivos con confirmación.
- Muestra mensajes de éxito o error según la acción realizada.

## Requisitos

- XAMPP o cualquier servidor local con Apache y PHP.
- Navegador web.

## Instalación y uso

1. Copiar la carpeta `SafeBox` dentro de:

```
C:\xampp\htdocs\
```

2. Abrir el panel de XAMPP e iniciar Apache.

3. Abrir el navegador e ingresar a:

```
http://localhost/SafeBox/
```

4. Seleccionar un archivo PDF, JPG o PNG menor a 5 MB.

5. Presionar el botón **Subir archivo**.

6. El archivo aparecerá en la tabla con las opciones de descargar o eliminar.

## Estructura del proyecto

```
SafeBox/
├── css/
│   └── style.css
├── js/
│   └── app.js
├── uploads/
│   └── .htaccess
├── GestorArchivos.php
├── index.php
├── subir.php
├── eliminar.php
├── descargar.php
└── README.md
```

## Clase utilizada

El proyecto utiliza la clase `GestorArchivos`, ubicada en el archivo `GestorArchivos.php`.

Esta clase permite organizar las principales funciones del sistema:

- `subir($archivo)`: valida y guarda el archivo en la carpeta uploads.
- `listar()`: obtiene los archivos almacenados y muestra sus datos.
- `eliminar($nombre)`: elimina un archivo luego de validar su nombre.
- `obtenerRutaSegura($nombre)`: verifica que el archivo exista y permite descargarlo de forma controlada.

## Medidas de seguridad aplicadas

- Validación del tipo MIME real del archivo.
- Validación de extensiones permitidas: PDF, JPG y PNG.
- Límite máximo de 5 MB por archivo.
- Renombrado aleatorio de los archivos para evitar conflictos y nombres inseguros.
- Uso de `basename()` para prevenir ataques de path traversal.
- Uso de `htmlspecialchars()` al mostrar mensajes y nombres de archivos.
- Carpeta `uploads` protegida mediante un archivo `.htaccess`.
- Bloqueo de archivos PHP dentro de la carpeta de subidas.
- Descarga controlada mediante el archivo `descargar.php`.
- Confirmación antes de eliminar un archivo.

## Pruebas realizadas

- Subida correcta de un archivo PDF.
- Visualización del archivo en el listado.
- Descarga correcta de un archivo almacenado.
- Eliminación correcta de un archivo.
- Rechazo de archivos no permitidos, como archivos `.txt`.
- Rechazo de archivos que superan el tamaño máximo de 5 MB.