<?php
namespace App\EventSubscriber;

use App\Event\SolicitudRegistrada;
use Psr\Log\LoggerInterface;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

final class TelegramSubscriber implements EventSubscriberInterface
{
    public function __construct(private LoggerInterface $logger) {}

    public static function getSubscribedEvents(): array
    {
        return [SolicitudRegistrada::class => 'onSolicitudRegistrada'];
    }

    public function onSolicitudRegistrada(SolicitudRegistrada $e): void
    {
        $this->logger->info("[TELEGRAM SIMULADO] Nueva solicitud #{$e->id}: {$e->titulo}");
    }
}