<?php
// src/EventSubscriber/AuditoriaSubscriber.php
namespace App\EventSubscriber;

use App\Event\SolicitudRegistrada;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

final class AuditoriaSubscriber implements EventSubscriberInterface
{
    public function __construct(private LoggerInterface $logger)
    {
    }

    public static function getSubscribedEvents(): array
    {
        return [SolicitudRegistrada::class => 'onSolicitudRegistrada'];
    }

    public function onSolicitudRegistrada(SolicitudRegistrada $e): void
    {
        $this->logger->info("[AUDITORIA] Se registró la solicitud #{$e->id}: {$e->titulo}");
    }
}