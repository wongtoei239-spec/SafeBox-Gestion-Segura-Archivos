const inputArchivo = document.getElementById('archivo');
const informacionArchivo = document.getElementById('informacionArchivo');

if (inputArchivo && informacionArchivo) {
    inputArchivo.addEventListener('change', function () {
        const archivo = this.files[0];

        if (!archivo) {
            informacionArchivo.textContent = '';
            return;
        }

        const tamanoMB = (archivo.size / 1024 / 1024).toFixed(2);

        informacionArchivo.innerHTML =
            '<i class="fa-solid fa-file-circle-check"></i> Archivo seleccionado: <strong>' +
            archivo.name +
            '</strong> (' +
            tamanoMB +
            ' MB)';
    });
}