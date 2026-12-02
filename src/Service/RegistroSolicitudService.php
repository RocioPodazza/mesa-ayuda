<?php
namespace App\Service;

use App\Exception\ReglaNegocioException;
use App\Repository\SolicitudRepository;
use App\Event\SolicitudRegistrada;
use App\Service\Notificador;
use App\Service\Notificador\Notificador as ServiceNotificador;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;


final class RegistroSolicitudService
{
    public function __construct(
        private EventDispatcherInterface $eventos,
        private SolicitudRepository $repository,
        private ServiceNotificador $notificador)
    {
    }

    public function registrar(string $titulo, string $descripcion): array
    {
        if (trim($titulo) === '') {
            throw new ReglaNegocioException('El título es obligatorio.');
        } 

        if (trim($descripcion) === '') {
            throw new ReglaNegocioException('La descripción es obligatoria');
        }
        $id = $this->repository->guardar($titulo, $descripcion);

        //Notificación
        $mensaje = $this->notificador->notificar("La solicitud" . $id . " fue creada.");

        //Evento
        $this->eventos->dispatch(new SolicitudRegistrada($id, $titulo));
        return [$id, $mensaje];
    }
}