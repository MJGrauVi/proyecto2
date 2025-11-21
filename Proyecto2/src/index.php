<?php
include_once "vendor/autoload.php"; //Indicamos la ubicación de la clase RouteCollector.
use Phroute\Phroute\Exception\HttpRouteNotFoundException; //Lanza la excepción cuando le indicas una ruta no reflejada en index.php
use Phroute\Phroute\RouteCollector; //Usamos la clase pero hay que indicar la ubicación de la clase.

include_once "env.php";
include_once "funciones.php";

//Crea una instancia del router.
$router = new RouteCollector();

//Define las rutas a las que va a responder mi aplicacion web..
$router->any('/', function(){
    return 'Esta es la URL principal de mi aplicación';
});
$router->get('/login', function(){
    return include_once "admin/views/login.php";
});
$router->get('/administracion', function(){
    return include_once "admin/views/welcome.php";
});
$router->get('/administracion/peliculas', function(){
    return include_once __DIR__ . "/admin/views/peliculas.php";
});
$router->get('/administracion/peliculas2', function(){
    return include_once "admin/views/peliculas2.php";
});
$router->get('/peliculas', function(){
    return include_once __DIR__ . "/admin/views/peliculas.php";
});
/*$router->get('/peliculas', function(){
    return include_once "admin/views/peliculas.php";
});*/
$router->get('/publicaciones', function(){
    return include_once "admin/views/publicaciones.php";
});
$router->get('letra-dni', function(){
    $respuesta="";
    $dni=$_GET['dni'];
    if(isset($dni)){
        $respuesta = "Al " . $dni. " le corresponde la letra " . calcularLetraDni($dni);
    }else{
        $respuesta = "No se ha recibido ningun parámetro";
    }
    include_once "admin/views/letraDni.php";
});
$router->post('letra-dni', function(){
    $respuesta = calcularLetraDni($_POST['dni']);
    return "Para el DNI ". ($_POST['dni']) . " la letra es " . $respuesta;
});
$router->get('administracion/movie/create',function(){ //Muestra el formulario de creación.
    include_once "admin/views/addPelicula.php";
});
$router->get('administracion/movie/{$id}/edit',function(){ //Muodificar una pelicula.
    include_once "admin/views/editPelicula.php";
});
//Rutas de trabajo con peliculas.
$router->post('/movie', function(){
    //Ruta para guardar una pelicula.
});
$router->delete('/movie/{id}', function($id){
    //Ruta para realizar el borrado de una pelicula.
});
$router->put('/movie/{$id}', function($id){
    //Instrucciones para modificar una pelicula ya guardada.
});
$router->get('/movie', function(){
    //Devuelve los datos de todas la peliculas.
});
$router->get('/movie/{$id',function($id){
    //Devuelve los datos de una pelicula.
});

/*var_dump($_SERVER['REQUEST_URI']);
var_dump($_SERVER['REQUEST_METHOD']);*/

try{
    # NB. You can cache the return value from $router->getData() so you don't have to create the routes each request - massive speed gains
    $dispatcher = new Phroute\Phroute\Dispatcher($router->getData());

    $response = $dispatcher->dispatch($_SERVER['REQUEST_METHOD'], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

}catch(httpRouteNotFoundException $e){
    return include_once "viewsNetflix/error404.php";

}
// Print out the value returned from the dispatched function
echo $response;