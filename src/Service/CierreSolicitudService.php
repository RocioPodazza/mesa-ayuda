<?php

namespace App\Service;

use App\Exception\ReglaNegocioException;
use App\Repository\SolicitudRepository;
use App\Service\Notificador\Notificador;

final class CierreSolicitudService
{
    public function __construct(
        private SolicitudRepository $repository, private Notificador $notificador
    ) {}

    public function cerrar(int $id, string $resolucion): string
    {
        $solicitud = $this->repository->findById($id);

        if (!$solicitud) {
            throw new ReglaNegocioException('La solicitud no existe.');
        }

        if ($solicitud['estado'] === 'cerrada') {
            throw new ReglaNegocioException('La solicitud ya se encuentra cerrada.');
        }

        if (trim($resolucion) === '') {
            throw new ReglaNegocioException('No se puede cerrar una solicitud sin resolucion.');
        }

        $this->repository->cerrarSolicitud($id);
        return $this->notificador->notificar("La solicitud #$id ({$solicitud['titulo']}) fue cerrada.");
    }
}
