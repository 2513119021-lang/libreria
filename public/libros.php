<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Libreria Libros</title>
        <link rel="stylesheet" href="assets/css/tokens.css">
        <link rel="stylesheet" href="assets/css/estilos.css">
    </head>
    <body>
        <header>
            <h1>Libros</h1>
            <nav aria-label="Principal">
                <ul>
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="libro.php" aria-current="page">Catalogo</a></li>
                    <li><a href="contacto.php">Contacto</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <a href="alta-libro.php" class="boton-agregar">Agregar libro +</a>
            <section class="tarjetas-libros">
                <article>
                    <img src="https://placehold.co/200x150" alt="Detalle de foto">
                    <div class="tarjeta-libro-info">
                        <h2>El Principito</h2>
                        <p class="etiqueta-autor">Autor: Antoine de Saint-Exupery</p>
                        <p class="etiqueta-genero">Genero: Ficcion</p>
                        <p class="tarjeta-libro-precio">Precio: $299.00</p>
                        <a class="enlace-detalle" href="producto_detalle.php?id=1">Ver detalle</a>
                        <p class="texto-secundario">Texto secundario o de detalle de producto</p>
                    </div>
                </article>

                <article>
                    <img src="https://placehold.co/200x150" alt="Detalle de foto">
                    <div class="tarjeta-libro-info">
                        <h2>El Principito</h2>
                        <p class="etiqueta-autor">Autor: Antoine de Saint-Exupery</p>
                        <p class="etiqueta-genero">Genero: Ficcion</p>
                        <p class="tarjeta-libro-precio">Precio: $299.00</p>
                        <a class="enlace-detalle" href="producto_detalle.php?id=1">Ver detalle</a>
                        <p class="texto-secundario">Texto secundario o de detalle de producto</p>
                    </div>
                </article>

            </section>
        </main>       
    </body>
</html>