<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Librería - Alta Libro</title>
        <link rel="stylesheet" href="assets/css/tokens.css">
        <link rel="stylesheet" href="assets/css/estilos.css">
    </head>
    <body>
        <header>
            <h1>Alta de Libro</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="productos.php">Catálogo</a></li>
                    <li><a href="contacto.php">Contacto</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <section>
                <h1>Agregar Nuevo Libro</h1>
                <form action="#" method="post">
                    <div class="campo">
                        <label for="nombre">Nombre del Libro:</label>
                        <input type="text" name="nombre" id="nombre" required>
                    </div>
                    <br>
                    <div class="campo">
                        <label for="categoria">Autor:</label>
                        <input type="text" name="categoria" id="categoria" required>
                    </div>
                    <br>
                    <div class="campo">
                        <label for="categoria">Genero:</label>
                        <input type="text" name="categoria" id="categoria" required>
                    </div>
                    <br>
                    <div class="campo">
                        <label for="precio">Precio:</label>
                        <input type="number" name="precio" id="precio" step="0.01" min="0">
                    </div>
                    <br>
                    <div class="campo">
                        <label for="stock">stock:</label>
                        <input type="number" name="stock" id="stock" min="0" max="999" required aria-describeby="ayudaStock">
                    </div>

                    <button type="submit" class="boton-agregar">Agregar Producto</button>
                </form>
            </section>
        </main>
        <footer>
            <p>&copy; 2026 Librería. Todos los derechos reservados.</p>
        </footer>
    </body>
</html>