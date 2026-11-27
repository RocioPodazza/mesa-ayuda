<?php

namespace App\Service\Notificador;

interface Notificador
{
    public function notificar(string $mensaje): string;
}