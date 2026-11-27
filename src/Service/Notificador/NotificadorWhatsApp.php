<?php

namespace App\Service\Notificador;

class NotificadorWhatsApp implements Notificador
{
    public function notificar(string $mensaje): string
    {
        return "💬 WhatsApp enviado: " . $mensaje;
    }
}
