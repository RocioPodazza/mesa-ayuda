<?php

namespace App\EventSubscriber;

use App\Event\SolicitudRegistrada;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

final class WhatsAppSubscriber implements EventSubscriberInterface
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
        $this->logger->info("[WHATSAPP SIMULADO -> equipo@mesa.com] Nueva solicitud #{$e->id}");
    }
}


