# proyecto-libreria

Catálogo de libros con ventas. Proyecto de la asignatura Aplicaciones Web (E-APW-2), grupo 401.

## Vista previa

https://github.com/2513119021-lang/libreria.git

## Dominio y entidades

| Entidad del curso | Equivalente en mi proyecto |
|---|---|
| Categoria | Género literario |
| Producto | Libro |
| Cliente / Usuario | Lector |
| Pedido + DetallePedido | Préstamo + DetallePrestamo |

## Estructura

    libreria/
    ├── datos/
    │   └── datos.json
    ├── docs/
    │   ├── bitacora.md
    │   ├── convenciones-kit.md
    │   └── investigacion-sistema.md
    ├── evidencia/
    │   ├── 127.0.0.1_8000_libros.png
    │   └── 127.0.0.1_8000_libro-detalle.png
    ├── public/
    │   ├── assets/
    │   │   └── css/
    │   │       ├── estilos.css
    │   │       └── tokens.css
    │   ├── alta-libro.php
    │   ├── contacto.php
    │   ├── index.php
    │   ├── libro-detalle.php
    │   └── libros.php
    ├── .gitignore
    └── README.md

## Estado

Unidad II (front end) completa. Siguiente: Unidad III (back end en PHP).

## Bitácora U2S06

1. Elegí categorías por género literario como Ficción, Romance y Terror porque en `libros.php` es más fácil filtrar y es como el cliente busca en una librería real.
2. Cada producto es un libro con título, autor y precio, lo definí así para mostrarlo completo en `libro-detalle.php` y que el lector sepa qué va a pedir prestado.
3. El pedido lo adapté como préstamo: en `alta-libro.php` registro el libro nuevo y en el carrito junto los libros para simular el préstamo con fecha y total, como en la evidencia de `public/`.