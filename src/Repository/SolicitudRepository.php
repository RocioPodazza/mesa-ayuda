<?php

namespace App\Repository;

use Symfony\Component\HttpFoundation\RequestStack;

final class SolicitudRepository
{
    public function __construct(
        private RequestStack $requestStack
    ) {}

    public function findAll(): array
    {
        $session = $this->requestStack->getSession();

        if (!$session->has('listadoDeSolicitudes')) {
            $session->set('listadoDeSolicitudes', [
                201 => ['id' => '201', 'titulo' => 'Impresora rota', 'descripcion' => 'No enciende', 'estado' => 'abierta'],
                202 => ['id' => '202', 'titulo' => 'Computadora rota', 'descripcion' => 'No enciende', 'estado' => 'enProceso'],
                203 => ['id' => '203', 'titulo' => 'Teclado roto', 'descripcion' => 'No funciona ninguno de los enters', 'estado' => 'abierta'],
                204 => ['id' => '204', 'titulo' => 'Monitor roto', 'descripcion' => 'La pantalla titila', 'estado' => 'cerrada'],
                205 => ['id' => '205', 'titulo' => 'Documentacion perdida', 'descripcion' => 'Faltan papeles', 'estado' => 'abierta']
            ]);
        }

        return $session->get('listadoDeSolicitudes');
    }

    public function findById(int $id): ?array
    {
        $solicitudes = $this->findAll();

        if (!isset($solicitudes[$id])) {
            return null;
        }

        return $solicitudes[$id];
    }

    public function guardar(string $titulo, string $descripcion): int
    {
        $session = $this->requestStack->getSession();
        $solicitudes = $this->findAll();
        $nuevoId = empty($solicitudes) ? 201 : max(array_keys($solicitudes)) + 1;

        $solicitudes[$nuevoId] = [
            'id'          => (string) $nuevoId,
            'titulo'      => $titulo,
            'descripcion' => $descripcion,
            'estado'      => 'abierta',
        ];

        $session->set('listadoDeSolicitudes', $solicitudes);
        return $nuevoId;
    }

    public function cerrarSolicitud(int $id): void
    {
        $session = $this->requestStack->getSession();
        $solicitudes = $this->findAll();

        if (isset($solicitudes[$id])) {
            $solicitudes[$id]['estado'] = 'cerrada';
            $session->set('listadoDeSolicitudes', $solicitudes);
        }
    }

}
