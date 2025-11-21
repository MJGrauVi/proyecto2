<?php

namespace App\Model;
use App\Class\Libro;
use Ramsey\Uuid\Uuid;
use \PDO;
class LibroModel
{


//Codigo de Miguel Angel, no me devuelve la vista y lanza error porque el forEach me devuelve null.
    public static function getAllUsers(): ?array{
        try {
            $conexion = new PDO ("mysql:host=mariadb;dbname=proyecto2", "mariajose", "gra200371");
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (\PDOException $error) {
            echo $error; //Para produccion cambiar a error_log()
            return null;
        }
        //Prepara y ejecuta la consulta.
        $sql = "SELECT * FROM libro";
        //prepare() Toma sentencia SQL, permite parametros, evita Inyeccion sql, devulve PDOStatement y luego llamas a execute().
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->execute(); //Que delvuelve execute();*********

        $resultado = $sentenciaPreparada->fetchAll(PDO::FETCH_ASSOC);//Devuelve array asociativo.

        //Procesa el resultado obtenido.
        if ($resultado) {
            $libros = []; //Creo un array vacio y segú se creen usuarios se van añadiendo al final del array.
            foreach ($resultado as $libro) {
                $libros[] = Libro::createFromArray($libro); //convierte cada fila en un objeto User usando createFromArray()
            }
            return $libros; //Devuelve el array de objetos.
        } else {
            return null;
        }

    }

    public static function getLibroById(string $id):? libro{
        try {
            $conexion = new PDO("mysql:host=mariadb;dbname=proyecto2", "mariajose", "gra200371");
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }catch (\PDOException $error){ //Si la contraseña es mala o BD caída lanza excepcion.
            echo $error;               //y si hay errores devuelve null, nunca rompe la ejecución.
            return null;
        }

        //$sql = "SELECT * FROM user where username=:username";

        $sql = "SELECT * FROM Libro where uuid=:uuid";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue('uuid',$id,PDO::PARAM_STR);//Asocia al parámetro uuid el valor actual $id,
        //aunque el valor de $id cambie después, la sentencia utilizará el que tenía en ese momento.

        $sentenciaPreparada->execute();

        $resultado = $sentenciaPreparada->fetch(PDO::FETCH_ASSOC);

        if($resultado){
            $libros = Libro::createFromArray($resultado);
            return $libro;
        }else{
            return null;
        }
    }

    public static function getLibroByTitulo(string $titulo):?Libro{

        try {
            $conexion = new PDO("mysql:host=mariadb;dbname=proyecto2", "mariajose", "gra200371");
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }catch (\PDOException $error){
            echo $error;
            return null;
        }

        //$sql = "SELECT * FROM user WHERE username=:username";

        $sql = "SELECT * FROM libro WHERE titulo=?"; //? Parámetro posicional, significa  parámetro, no tiene nombre.
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue(1,$titulo,PDO::PARAM_STR);//1 indica el primer ? en la consulta, el valor se pasa por posición.

        $sentenciaPreparada->execute();

        $resultado = $sentenciaPreparada->fetch(PDO::FETCH_ASSOC);

        if($resultado){
            $libro = Libro::createFromArray($resultado);
            return $libro;
        }else{
            return null;
        }

    }


    public static function deleteAllLibro():bool{

        return true;
    }


    public static function deleteLibroById(string $id):bool{
        try{
            $conexion = new PDO("mysql:host=mariadb;dbname=proyecto2", "mariajose", "gra200371");
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }CATCH(\PDOException $error){
            echo $error;
            return false;

        }
        //$sql = "SELECT * FROM libro where id=:id";
        $sql = "DELETE FROM libro WHERE id=:id";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue('id',$id);
        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount()>0){
            return true;
        }else{
            return false;
        }
    }

    public static function updateLibro(Libro $libro):?bool{
        try{
            $conexion = new PDO("mysql:host=mariadb;dename=proyecto2", "mariajose", "gra200371");
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        }catch(\PDOException $error){
            echo $error;
            return false;

        }
        $sql = "UPDATE libro SET  id=:id, titulo=:titulo, autor=:autor, precio=:precio,";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue('id', $libro->getId());
        $sentenciaPreparada->bindValue('titulo',$libro->getTitulo());
        $sentenciaPreparada->bindValue('autor',$libro->getAutor());
        $sentenciaPreparada->bindValue('precio',$libro->getPrecio());



        $sentenciaPreparada->execute();

        if($sentenciaPreparada->rowCount() > 0 ){
            return true;

        }else{
            return false;
        }

    }

    public static function savelibro(Libro $libro):bool {
        TRY {
            $conexion = new PDO("mysql:host=mariadb;dbname=proyecto2", "mariajose", "gra200371");
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }catch(\PDOException $error){
            echo $error;
            return false;
        }
        $sql = "INSERT INTO libro values (:id, :titulo, :autor, :precio)";
        $sentenciaPreparada = $conexion->prepare($sql);

        $sentenciaPreparada->bindValue('id', $libro->getId());
        $sentenciaPreparada->bindValue('titulo', $libro->getTitulo());
        $sentenciaPreparada->bindValue('autor', $user->getAutor());
        $sentenciaPreparada->bindValue('precio', $user->getPrecio());


        $sentenciaPreparada->execute();
        if($sentenciaPreparada->rowCount() > 0) {
            return true;
        }else{
            return false;
        }

    }
}
