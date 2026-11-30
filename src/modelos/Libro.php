<?php
declare(strict_types = 1);

class Libro{
    private int $id;
    private string $titulo;
    private string $autor;
    private Genero $genero;
    private float $precio;
    private string $descripcion;
    private int $stock;
    private string $isbn;
    private string $imagen;

   public function __construct(int $id, string $titulo, string $autor, Genero $genero, float $precio, string $descripcion, int $stock, string $isbn, string $imagen){
    $this->id = $id;
    $this->titulo = $titulo;
    $this->autor = $autor;
    $this->genero = $genero;
    $this->precio = $precio;
    $this->descripcion = $descripcion;
    $this->stock = $stock;
    $this->isbn = $isbn;
    $this->imagen = $imagen;
   }

   public static function desdeArreglo(array $datos): self{
    return new self(
        $datos['id'],
        $datos['titulo'],
        $datos['autor'],
        new Genero($datos['genero']),
        $datos['precio'],
        $datos['descripcion'],
        $datos['stock'],
        $datos['isbn'],
        $datos['imagen']
    );
   }

   public function obtenerTitulo(): string{
    return $this->titulo;
   }

   public function obtenerGenero(): Genero{
    return $this->genero;
   }

   public function obtenerPrecioFormateado(): string{
    return '$' . number_format($this->precio, 2);
   }

   public function estaDisponible(): bool{
    return $this->stock > 0;
   }
}