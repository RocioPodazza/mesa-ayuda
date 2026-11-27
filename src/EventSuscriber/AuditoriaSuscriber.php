<?php
// src/EventSubscriber/AuditoriaSubscriber.php
namespace App\EventSubscriber;

use App\Event\SolicitudRegistrada;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

final class AuditoriaSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [SolicitudRegistrada::class => 'onSolicitudRegistrada'];
    }

    public function onSolicitudRegistrada(SolicitudRegistrada $e): void
    {
        error_log("[AUDITORIA] Se registró la solicitud #{$e->id}: {$e->titulo}");
    }
}