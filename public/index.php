<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/datos/RepositorioLibro.php';
require_once __DIR__ . '/../src/utilidades/vistas.php';
require_once __DIR__ . '/../src/datos/conectar.php';
require_once __DIR__ . '/../src/datos/AccesoDatosException.php';
require_once __DIR__ . '/../src/datos/LibroDAO.php';

$destacados = [];
$servicioDisponible = true;

try {
    $destacados = array_slice((new LibroDAO(conectar()))->obtenerTodos(), 0, 3);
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
    <title>Inicio</title>
    <link rel="stylesheet" href="assets/css/tokens.css">
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <header>
        <h1>Mi Librería</h1>
        <nav aria-label="Principal">
            <ul>
                <li><a href="index.php" aria-current="page">Inicio</a></li>
                <li><a href="libros.php">Catálogo</a></li>
                <li><a href="contacto.php">Contacto</a></li>
            </ul>
        </nav>
    </header>
    <main class="contenedor">
        <div class="card">
            <h1>Bienvenido</h1>
            <p>Esta es mi librería de libros.</p>
            <a href="libros.php" class="boton-agregar">Ver catálogo</a>
        </div>

        <?php if ($servicioDisponible): ?>
        <section class="tarjetas-libros">
            <?php foreach ($destacados as $libro): ?>
                <?php mostrarTarjetaLibro($libro, 3); ?>
            <?php endforeach; ?>
        </section>
        <?php else: ?>
            <?php mostrarAvisoServicio(); ?>
        <?php endif; ?>
    </main>
    <footer>
        <p>&copy; 2024 Tienda Tec. Todos los derechos reservados.</p>
    </footer>
</body>
</html>