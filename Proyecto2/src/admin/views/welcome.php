<?php
$titulo="Administracion de Netflix";

include_once "admin/views/template/head.admin.php";
include_once "admin/views/template/header.admin.php";
include_once "admin/views/template/aside.admin.php";

$tituloSeccion="Resumen";
include_once "admin/views/template/main.header.admin.php";
$peliculas=[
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
      <th scope="col">Director</th>
      <th scope="col">Duración</th>
    </tr>
  </thead>
  <tbody>
  <?php
    for ($i=0; $i < count($peliculas); $i++) {
        echo "<tr><th scope='row'>" . $i+1 . "</th>";
        echo "<td>" . $peliculas[$i]['titulo'] . "</td>";
        echo "<td>" . $peliculas[$i]['director'] . "</td>";
        echo "<td>" . $peliculas[$i]['duracion'] . "</td>";
        echo "</tr>";
    }
  ?>

  </tbody>
</table>
<?php
include_once "admin/views/template/footer.admin.php";