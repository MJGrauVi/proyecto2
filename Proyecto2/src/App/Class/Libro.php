<?php
namespace App\Class;

class Libro implements \JsonSerializable
{
private string $titulo;
private string $autor;
private float $precio;
public function __construct( string $id, string $titulo, string $autor, float $precio){
    $this->id = $id;
    $this->titulo = $titulo;
    $this->autor = $autor;
    $this->precio = $precio;

}

    public function getId(): string{
        return $this->id;
    }
    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getAutor(): string
    {
        return $this->autor;
    }

    public function getPrecio(): float
    {
        return $this->precio;
    }

    public function setPrecio(float $precio): void
    {
        $this->precio = $precio;
    }

    public function jsonSerialize(): mixed
    {
        return[
            'titulo' => $this->titulo,
            'autor' => $this->autor,
        ];
    }
    public static function createFromArray(array $libroData):Libro{
        if(!isset($libroData['uuid'])){
            $libroData['uuid']=Uuid::uuid4()->toString();
        }

        $libro = new Libro(
            Uuid::fromString($libroData['uuid']),
            $libroData["titulo"]?? null,
            $libroData["autor"]?? null,
            $libroData["precio"] ?? null,
        );
        return $libro;
    }
}