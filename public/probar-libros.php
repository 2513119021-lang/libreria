<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/datos/RepositorioLibro.php';

$repositorio = new RepositorioLibro();

echo '<pre>';
echo 'Busco el id 3: ' . $repositorio->buscarPorId(3)->obtenerTitulo() . "\n";

try {
    $repositorio->buscarPorId(9999);
} catch (OutOfBoundsException $error) {
    echo 'Busco el id 9999: ' . $error->getMessage() . "\n";
}
echo '</pre>';