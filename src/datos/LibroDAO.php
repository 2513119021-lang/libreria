<?php
declare(strict_types=1);

require_once __DIR__ . '/../modelos/Libro.php';
require_once __DIR__ . '/AccesoDatosException.php';

// Único lugar que sabe cómo se leen los libros de la base de datos.
// Tiene los mismos métodos que RepositorioLibro (S7): las vistas casi no se enteran del cambio.
class LibroDAO
{
    // El JOIN devuelve la categoría como texto, con los mismos campos que tenía datos.json.
    private const CONSULTA_BASE = 'SELECT l.id, l.titulo, l.autor, c.nombre AS categoria, l.precio, l.descripcion, l.stock, l.imagen
                                   FROM libros l
                                   INNER JOIN categorias c ON c.id = l.categoria_id';

    private PDO $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    public function obtenerTodos(): array
    {
        $registros = $this->leerRegistros(self::CONSULTA_BASE . ' ORDER BY l.id');

        return $this->convertirALibros($registros);
    }

    public function obtenerPorId(int $id): ?Libro
    {
        $registros = $this->leerRegistros(self::CONSULTA_BASE . ' WHERE l.id = :id', [':id' => $id]);

        if ($registros === []) {
            return null;
        }

        return Libro::desdeArreglo($registros[0]);
    }

    private function leerRegistros(string $consulta, array $parametros = []): array
    {
        try {
            $sentencia = $this->conexion->prepare($consulta);
            $sentencia->execute($parametros);

            return $sentencia->fetchAll();
        } catch (PDOException $error) {
            // El detalle técnico va al registro del servidor; el visitante recibe un mensaje general.
            error_log('LibroDAO: ' . $error->getMessage());
            throw new AccesoDatosException('No se pudo consultar el catálogo.', 0, $error);
        }
    }

    private function convertirALibros(array $registros): array
    {
        return array_map(
            fn (array $registro) => Libro::desdeArreglo($registro),
            $registros
        );
    }
}