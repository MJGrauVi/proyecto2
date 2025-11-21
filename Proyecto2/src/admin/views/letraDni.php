<?php
$titulo="Administracion de publicaciones";

include_once "admin/views/template/head.admin.php";
include_once "admin/views/template/header.admin.php";
include_once "admin/views/template/aside.admin.php";

$tituloSeccion="Cálculo de letra del DNI";
include_once "admin/views/template/main.header.admin.php";
?>
    <div>
        <?=$respuesta?>
    </div>
<?php
include_once "admin/views/template/footer.admin.php";