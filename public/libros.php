<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/datos/conectar.php';
require_once __DIR__ . '/../src/datos/AccesoDatosException.php';
require_once __DIR__ . '/../src/datos/LibroDAO.php';
require_once __DIR__ . '/../src/utilidades/vistas.php';

$busqueda = trim((string) ($_GET['q'] ?? ''));
$libros = [];
$servicioDisponible = true;

try {
    $dao = new LibroDAO(conectar());
    $libros = $busqueda === '' ? $dao->obtenerTodos() : $dao->buscarPorNombre($busqueda);
} catch (AccesoDatosException $error) {
    $servicioDisponible = false;
    marcarServicioNoDisponible();
}
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Librería Libros</title>
        <link rel="stylesheet" href="assets/css/tokens.css">
        <link rel="stylesheet" href="assets/css/estilos.css">
    </head>
    <body>
        <header>
            <h1>Libros</h1>
            <nav aria-label="Principal">
                <ul>
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="libros.php" aria-current="page">Catálogo</a></li>
                    <li><a href="contacto.php">Contacto</a></li>
                </ul>
            </nav>
        </header>

        <main> 
            <a href="alta-libro.php" class="boton-agregar">Agregar libro +</a>
            <form class="busqueda" method="get" action="libros.php" role="search">
                <label for="q">Buscar por nombre:</label>
                <input type="search" name="q" id="q" value="<?= escapar($busqueda) ?>">
                <button type="submit">Buscar</button>
            </form>

            <?php if (!$servicioDisponible): ?>
            <?php mostrarAvisoServicio(); ?>
            <?php elseif ($libros === []): ?>
                <p>No encontramos libros con ese nombre.</p>
            <?php else: ?>
            <section class="tarjetas-libros">
                <?php foreach ($libros as $libro): ?>
                <?php mostrarTarjetaLibro($libro, 3); ?>
                <?php endforeach; ?>
            </section>
            <?php endif; ?>
               
            <section class="tarjetas-productos">
                 <?php foreach ($libros as $libro): ?>
                    <?php mostrarTarjetaLibro($libro, 2) ?>
                <?php endforeach; ?>
            </section>
        </main>
    </body>
</html>