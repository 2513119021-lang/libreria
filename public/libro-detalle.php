<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/datos/conectar.php';
require_once __DIR__ . '/../src/datos/AccesoDatosException.php';
require_once __DIR__ . '/../src/datos/LibroDAO.php';
require_once __DIR__ . '/../src/utilidades/vistas.php';

$idSolicitado = (int) filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

$libroEncontrado = true;
$servicioDisponible = true;
try {
    $libro = (new LibroDAO(conectar()))->buscarPorId($idSolicitado);
} catch (OutOfBoundsException $error) {
    $libroEncontrado = false;
    http_response_code(404);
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
    <title><?= escapar($tituloPagina) ?> | Librería Libros</title>
    <link rel="stylesheet" href="assets/css/tokens.css">
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>
    <header>
        <h1>Libros</h1>
        <nav aria-label="Principal">
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="libros.php">Catálogo</a></li>
                <li><a href="contacto.php">Contacto</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <a class="boton-volver" href="libros.php">Volver al catálogo</a>
        <?php if (!$servicioDisponible): ?>
        <h1>Catálogo no disponible</h1>
        <?php mostrarAvisoServicio(); ?>
        <?php elseif ($libroEncontrado): ?>
        <h1><?= escapar($libro->obtenerTitulo()) ?></h1>
        <p>Precio: <?= $libro->obtenerPrecioFormateado() ?></p>
        <?php mostrarDisponibilidad($libro); ?>
        <?php else: ?>
        <h1>Libro no encontrado</h1>
        <p>El libro que buscas no existe o ya no está disponible.</p>
        <a href="libros.php">Volver al catálogo</a>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2024 Tienda Tec. Todos los derechos reservados.</p>
    </footer>
</body>
</html>