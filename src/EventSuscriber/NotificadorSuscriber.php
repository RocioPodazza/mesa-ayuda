<?php

namespace App\EventSubscriber;

use App\Event\SolicitudRegistrada;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

final class NotificadorSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [SolicitudRegistrada::class => 'onSolicitudRegistrada'];
    }

    public function onSolicitudRegistrada(SolicitudRegistrada $e): void
    {
        echo "[WHATSAPP SIMULADO -> equipo@mesa.com] Nueva solicitud #{$e->id}\n";
    }
}