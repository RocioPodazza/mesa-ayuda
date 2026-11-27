<?php
namespace App\Service;

use App\Exception\ReglaNegocioException;
use App\Repository\SolicitudRepository;
use App\Service\Notificador\Notificador;
use App\Event\SolicitudRegistrada;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;


final class RegistroSolicitudService
{
    public function __construct(private EventDispatcherInterface $eventos, private SolicitudRepository $repository, private Notificador $notificador) {}

    public function registrar(string $titulo, string $descripcion): int
    {
        if (trim($titulo) === '') {
            throw new ReglaNegocioException('El título es obligatorio.');
        } 

        if (trim($descripcion) === '') {
            throw new ReglaNegocioException('La descripción es obligatoria');
        }
        $id = $this->repository->guardar($titulo, $descripcion);

        //Evento
        $this->eventos->dispatch(new SolicitudRegistrada($id, $titulo));
        return $id;
    }

    /*public function registrar(string $titulo, string $descripcion): array
    {
        if (trim($titulo) === '') {
            throw new ReglaNegocioException('El título es obligatorio.');
        }

        if (trim($descripcion) === '') {
            throw new ReglaNegocioException('La descripción es obligatoria.');
        }

        $id = $this->repository->guardar($titulo, $descripcion);
        $mensaje = $this->notificador->notificar("Nueva solicitud, " . $id . ", fue creada! ");

        return [$id, $mensaje];
    }*/
}