# Revisión de Código Limpio - U3S07

| # | Principio | Qué encontré (archivo y detalle) | Qué cambié | Commit |
|---|---|---|---|---|
| 1 | Repetición | Antes la tarjeta de libro estaba copiada en `libros.php` y en `index.php` | Se creó la función `mostrarTarjetaLibro()` en `src/utilidades/vistas.php` y ya solo se llama en las dos páginas | U3S07: destacados dinamicos en inicio |
| 2 | Objetos | Antes se leía el JSON directo con `file_get_contents` en cada página | Se creó `RepositorioLibro` con propiedades privadas y método `obtenerTodos()` para centralizar el acceso a datos | U3S07: catalogo, detalle y destacados dinamicos |
| 3 | Nombres | En `index.php` la variable era confusa para los destacados | Se usó `$destacados` y `$repositorio` con nombres claros que dicen qué hacen | U3S07: destacados dinamicos en inicio |