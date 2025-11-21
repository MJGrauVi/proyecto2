<?php
require_once "vendor/autoload.php";
include_once "env.php";
require_once "funciones.php";

session_start();

//Directiva para insertar o utilizar la clase RouteCollector
use Phroute\Phroute\Exception\HttpRouteNotFoundException;
use Phroute\Phroute\Dispatcher;
use Phroute\Phroute\RouteCollector;
use Ramsey\Uuid\Uuid;

//Instancia una variable de la clase RouteCollector.
$router = new RouteCollector();

//Definir los filtros de las rutas.


//Rutas de Usuario CRUD
//Rutas asociadas a las vistas de usuario.
$router->get('/user/{id}/edit/', [UserController::class, 'edit'],["before" => 'auth']);//Añadimos filtro.
$router->get('/user/create/', [UserController::class, 'create'],['before' =>'auth']);
$router->get('/login', [UserController::class, 'show_login']); //Muestra el formularioLogin
$router->post('/user/login', [UserController::class, 'verify']); //ok procesa el formularioLogin
$router->get('/user/logout', [UserController::class, 'logout'],['before' =>'auth']); //Eliminar un ususario.

//Rutas para la aplicacion web visual
$router->get('/user', [UserController::class, 'index']);
$router->get('/user/{id}', [UserController::class, 'show']); // muestra el formularioRegistro
$router->post('/user', [UserController::class, 'store']);
$router->put('/user/{id}',[UserController::class,'update']);
$router->delete('/user/{id}', [UserController::class, 'destroy'],["before"=>'admin']);

//Rutas de Servicio API REST  ****ver *******
$router->get('/api/user',[UserController::class,'index']);
$router->get('/api/user/{id}',[UserController::class,'show']);
$router->post('/api/user',[UserController::class,'store']);
$router->put('/api/user/{id}',[UserController::class,'update']);
$router->delete('/api/user/{id}',[UserController::class,'destroy']);


$router->get('/password', function () {
    $length = $_GET['length'] ?? 8;
    $password = generatePassword((int)$length);
    $titulo = "Generar Contraseña";
    $contenido = "Contraseña generada: <strong>$password</strong>";
    include_once('vistas/public/generarPassword.php');
});

/*********************************************************/
// Creamos el Dispatcher con todas las rutas registradas
$dispatcher = new Dispatcher($router->getData());

//Obtenemos métodos HTTP y URI, con valores por defecto por si no están definidos.
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);//Parse_url devuelve solo la parte de la ruta
//sin la query string /login?redirect=dashboard solo deboveria /login y tampoco el domnio.
try {
    // Intentamos despachar la ruta correspondiente
    // dispatch() ejecuta la función asociada a la ruta y devuelve su resultado
    echo $dispatcher->dispatch($method, $uri);

} catch (HttpRouteNotFoundException $e) {
    // Si la ruta no existe, mostramos la página de error 404
    include_once DIRECTORIO_VISTAS_BACKEND . "error404.php";
}