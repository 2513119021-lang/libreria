<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/datos/conectar.php';
require_once __DIR__ . '/../src/utilidades/vistas.php';

$pdo = conectar();
$stmt = $pdo->query("SELECT id, titulo, autor, precio, descripcion, imagen, stock FROM libros ORDER BY titulo");
$libros = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
        <section class="tarjetas-productos">
            <?php foreach ($libros as $libro): ?>
                <?php mostrarTarjetaLibro($libro, 2); ?>
            <?php endforeach; ?>
        </section>
    </main>
</body>
</html>