<?php
declare(strict_types = 1);

require_once __DIR__ . '/../modelos/Genero.php';
require_once __DIR__ . '/../modelos/Libro.php';

class RepositorioLibro{
    private string $rutaArchivo;
    private array $libros = [];

    public function __construct(){
        $this->rutaArchivo = __DIR__ . '/../../datos/datos.json';
        $this->cargarDatos();
    }

    private function cargarDatos(): void{
        $contenido = file_get_contents($this->rutaArchivo);
        $datos = json_decode($contenido, true);

        foreach($datos['libros'] as $item){
            $this->libros[] = Libro::desdeArreglo($item);
        }
    }

    public function obtenerTodos(): array{
        return $this->libros;
    }

    public function buscarPorId(int $id): Libro{
        foreach($this->obtenerTodos() as $libro){
            if($libro->obtenerId() === $id){
                return $libro;
            }
        }
        throw new OutOfBoundsException("No existe un libro con id $id.");
    }

    public function obtenerPorId(int $id): ?Libro{
        foreach($this->obtenerTodos() as $libro){
            if($libro->obtenerId() === $id){
                return $libro;
            }
        }
        return null;
    }

    public function obtenerGeneros(): array{
        $generos = [];
        foreach($this->libros as $libro){
            $nombre = $libro->obtenerGenero()->obtenerNombre();
            if(!in_array($nombre, $generos)){
                $generos[] = $nombre;
            }
        }
        return $generos;
    }
}