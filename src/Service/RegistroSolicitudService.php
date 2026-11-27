<?php
namespace App\Service;

use App\Exception\ReglaNegocioException;
use App\Repository\SolicitudRepository;
use App\Service\Notificador\Notificador;

final class RegistroSolicitudService
{
    public function __construct(private SolicitudRepository $repository, private Notificador $notificador)
    {
    }

    public function registrar(string $titulo, string $descripcion): array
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
    }
}