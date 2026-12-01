<?php
declare(strict_types=1);

require_once __DIR__ . '/../modelos/Libro.php';

function escapar(string $texto): string
{
    return htmlspecialchars($texto, ENT_QUOTES, 'UTF-8');
}

function mostrarTarjetaLibro(Libro $libro, int $nivelTitulo = 2): void
{
    $titulo = 'h' . $nivelTitulo;
    $nombre = escapar($libro->obtenerTitulo());
    $autor = escapar($libro->obtenerAutor());
    $genero = escapar($libro->obtenerGenero()->obtenerNombre());
    ?>
    <article class="tarjeta-libro">
        <img src="<?= escapar($libro->obtenerImagen()) ?>" alt="Portada de <?= $nombre ?>">
        <div class="tarjeta-libro-info">
            <<?= $titulo ?>><?= $nombre ?></<?= $titulo ?>>
            <p class="etiqueta-autor">Autor: <?= $autor ?></p>
            <p class="etiqueta-genero">Género: <?= $genero ?></p>
            <p class="etiqueta-libro-precio">Precio: <?= $libro->obtenerPrecioFormateado() ?></p>
            <?php mostrarDisponibilidad($libro) ?>
            <a class="enlace-detalle" href="libro-detalle.php?id=<?= $libro->obtenerId() ?>">Ver detalle</a>
        </div>
    </article>
    <?php
}

function mostrarDisponibilidad(Libro $libro): void
{
    if ($libro->estaDisponible()) {
        echo '<p class="disponibilidad disponible">Disponible</p>';
        return;
    }
    echo '<p class="disponibilidad agotado">Agotado</p>';
}

// Si la base no responde, el visitante ve un aviso general y el navegador recibe un 503.
function marcarServicioNoDisponible(): void
{
    http_response_code(503);
}

function mostrarAvisoServicio(): void
{
    echo '<p class="aviso-servicio" role="alert">El catálogo no está disponible por el momento. Intenta de nuevo en unos minutos.</p>';
}