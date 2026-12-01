<?php
declare(strict_types = 1);

class Genero{
    private string $nombre;

   public function __construct(string $n){
    $this->nombre = $n;
   }

   public function obtenerNombre(): string{
    return $this->nombre;
   }
}
?>