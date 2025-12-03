<?php
$titulo="Administracion de Películas";

include_once __DIR__ . "/template/head.admin.php";
include_once __DIR__ . "/template/header.admin.php";
include_once __DIR__ . "/template/aside.admin.php";

$tituloSeccion="Añadir una película";
include_once __DIR__ . "/template/main.header.admin.php";
?>

    <form method="post" action="/movie" enctype="multipart/form-data">

        <div class="mb-3">
            <label for="formControlNombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="formControlNombre" name="nombre">
        </div>
        <div class="mb-3">
            <label for="formControlSinopsis" class="form-label">Sinopsis</label>
            <textarea type="text" class="form-control" rows="3" id="formControlSinopsis" name="sinopsis"></textarea>
        </div>
        <div class="mb-3">
            <label for="formControlGenero" class="form-label">Género</label>
            <select class="form-select" aria-label="Género" id="formControlGenero" name="genero">
                <option value="accion">Acción</option>
                <option value="comedia">Comedia</option>
                <option value="drama">Drama</option>
                <option value="terror">Terror</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="formControlLenguajes" class="form-label">Lenguajes</label>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="español" id="checkSpanish" name="lenguaje[]">
                <label for="form-check-label" for="checkDefault">Español</label>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" value="english" id="checkEnglish" name="lenguaje[]" checked>
                <label for="form-check-label" for="checkEnglish">Inglés</label>
            </div>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" value="french" id="checkFrench" name="lenguaje[]">
                <label for="form-check-label" for="checkFrench">Francés</label>
            </div>
        </div>
        <div class="mb-3">
            <div class="input-group mb-3">
                <input type="file" class="form-control" id="inputGroupPoster" name="poster">
                <label for="inputGroupPoster" class="input-group-text">Upload</label>
            </div>
        </div>
        <div>
            <div class="mb-3">
                <input type="submit" value="Enviar" class="btn btn-primary">
            </div>
        </div>

    </form>
<?php
include_once __DIR__ ."/template/footer.admin.php";