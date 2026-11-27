<?php

namespace App\Service\Notificador;

class NotificadorEmail implements Notificador
{
    public function notificar(string $mensaje): string
    {
        return "📧 EMAIL enviado: " . $mensaje;
    }
}
