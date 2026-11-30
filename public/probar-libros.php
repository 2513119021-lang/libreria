<?php
declare(strict_types = 1);

require_once __DIR__ . '/../src/modelos/Genero.php';
require_once __DIR__ . '/../src/modelos/Libro.php';

$fantasia = new Genero('Fantasía');
$romance = new Genero('Romance');

echo $fantasia->obtenerNombre().'<br>';
echo $romance->obtenerNombre().' <br> ---------------- <br> ';

$libro = Libro::desdeArreglo([
    'id' => 1,
    'titulo' => 'Harry Potter',
    'autor' => 'J.K. Rowling',
    'genero' => 'Fantasía',
    'precio' => 499.00,
    'descripcion' => 'Un joven descubre que es mago',
    'stock' => 0,
    'isbn' => '978-847888',
    'imagen' => 'https://placehold.co/200x150?text=Harry+Potter'
]);

echo $libro->obtenerTitulo(). ' (' .$libro->obtenerGenero()->obtenerNombre(). ') y cuesta ' .$libro->obtenerPrecioFormateado(). '<br>';
echo $libro->estaDisponible() ? 'Existe libro' : 'Agotado';
?>