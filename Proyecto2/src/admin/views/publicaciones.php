<?php
$titulo="Administracion de publicaciones";

include_once "admin/views/template/head.admin.php";
include_once "admin/views/template/header.admin.php";
include_once "admin/views/template/aside.admin.php";

$tituloSeccion="Publicaciones";
include_once "admin/views/template/main.header.admin.php";
$publicaciones=[
    ["titulo"=>"Titanic",
        "director"=>"James Cameron",
        "duracion"=>190],
    ["titulo"=>"Terminator 2",
        "director"=>"James Cameron",
        "duracion"=>125],
    ["titulo"=>"Sisu",
        "director"=>"Jalmari Helander",
        "duracion"=>125]
];
?>
<table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Título</th>
      <th scope="col">Editor</th>
      <th scope="col">tema</th>
    </tr>
  </thead>
  <tbody>
  <?php
    for ($i=0; $i < count($publicaciones); $i++) {
        echo "<tr><th scope='row'>" . $i+1 . "</th>";
        echo "<td>" . $publicaciones[$i]['titulo'] . "</td>";
        echo "<td>" . $publicaciones[$i]['director'] . "</td>";
        echo "<td>" . $publicaciones[$i]['duracion'] . "</td>";
        echo "</tr>";
    }
  ?>

  </tbody>
</table>
<?php
include_once "admin/views/template/footer.admin.php";