<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/datos/RepositorioLibro.php';

$repositorio = new RepositorioLibro();

echo '<pre>';
foreach ($repositorio->obtenerTodos() as $libro) {
    echo $libro->obtenerId() . ' | '
        . $libro->obtenerTitulo() . ' | '
        . $libro->obtenerPrecioFormateado() . "\n";
}
echo '</pre>';