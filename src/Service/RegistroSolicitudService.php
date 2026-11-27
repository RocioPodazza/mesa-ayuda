<?php
namespace App\Service;

use App\Exception\ReglaNegocioException;
use App\Repository\SolicitudRepository;

final class RegistroSolicitudService
{
    public function __construct(private SolicitudRepository $repository)
    {
    }

    public function registrar(string $titulo, string $descripcion): int
    {
        if (trim($titulo) === '') {
            throw new ReglaNegocioException('El título es obligatorio.');
        }

        if (trim($descripcion) === '') {
            throw new ReglaNegocioException('La descripción es obligatoria.');
        }

        return $this->repository->guardar($titulo, $descripcion);
    }
}