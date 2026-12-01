<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/datos/RepositorioLibro.php';
require_once __DIR__ . '/../src/utilidades/vistas.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$repositorio = new RepositorioLibro();
$libro = $repositorio->obtenerPorId($id);

if ($libro === null) {
    http_response_code(404);
    $tituloPagina = 'Libro no encontrado';
} else {
    $tituloPagina = $libro->obtenerTitulo();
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

        <?php if ($libro === null): ?>
            <h2>Libro no encontrado</h2>
            <p>El libro que buscas no existe.</p>
        <?php else: ?>
            <h2><?= escapar($libro->obtenerTitulo()) ?></h2>
            <div>
                <img src="<?= escapar($libro->obtenerImagen()) ?>" alt="Portada de <?= escapar($libro->obtenerTitulo()) ?>">
                <p>Autor: <?= escapar($libro->obtenerAutor()) ?></p>
                <p>Género: <?= escapar($libro->obtenerGenero()->obtenerNombre()) ?></p>
                <p>Precio: <?= $libro->obtenerPrecioFormateado() ?></p>
                <p>Descripción: <?= escapar($libro->obtenerDescripcion()) ?></p>
                <?php mostrarDisponibilidad($libro) ?>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2024 Tienda Tec. Todos los derechos reservados.</p>
    </footer>
</body>
</html>