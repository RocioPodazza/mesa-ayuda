<?php
// src/Event/SolicitudRegistrada.php
namespace App\Event;

final class SolicitudRegistrada
{
    public function __construct(
        public readonly int $id,
        public readonly string $titulo,
    ) {}
}