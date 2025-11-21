<?php
$titulo="Administracion de Películas";

include_once __DIR__ . "/template/head.admin.php";
include_once __DIR__ . "/template/header.admin.php";
include_once __DIR__ . "/template/aside.admin.php";

$tituloSeccion="Añadir una película";
include_once __DIR__ . "/template/main.header.admin.php";
?>

    <form method="post" action="/movie">

        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">Email address</label>
            <input type="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
        </div>
        <div class="mb-3">
            <label for="exampleFormControlTextarea1" class="form-label">Example textarea</label>
            <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
        </div>
    </form>
<?php
include_once __DIR__ ."/template/footer.admin.php";