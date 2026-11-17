<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class SolicitudController extends AbstractController
{
    //Listado de las solicitudes - provisional
    private function getSolicitudes(SessionInterface $session): array
    {
        if (!$session->has('listadoDeSolicitudes')) {
            $session->set('listadoDeSolicitudes', [
                201 => ['titulo' => 'Impresora no enciende', 'estado' => 'abierta'],
                202 => ['titulo' => 'Computadora rota', 'estado' => 'abierta'],
                203 => ['titulo' => 'Sistema caido', 'estado' => 'cerrada'],
                204 => ['titulo' => 'Teclado no funciona', 'estado' => 'abierta'],
                205 => ['titulo' => 'Monitor titila', 'estado' => 'abierta'],
                206 => ['titulo' => 'Documentacion faltante', 'estado' => 'cerrada']
            ]);
        }

        return $session->get('listadoDeSolicitudes');
    }

    private function getEstados (SessionInterface $session): array
    {
        if (!$session->has('estados')) {
            $session->set('estados', [
                'abierta' => 'Abierta', 'enProceso' => 'En proceso', 'cerrada' => 'Cerrada'
            ]);
        }

        return $session->get('estados');
    }

    //Muestra las solicitudes existentes
    #[Route('/solicitudes', name: 'solicitud_lista', methods: ['GET'])]
    public function lista(Request $request): Response
    {
        $solicitudes = $this->getSolicitudes($request->getSession());
        $estados = $this->getEstados($request->getSession());
        $estado = $request->query->get('estado');
        //Si se ingreso un estado = /solicitudes?estado=abierta
        if ($estado !== null && $estado !== '') {
            $solicitudes = array_filter($solicitudes, function ($solicitud) use ($estado) {
                return $solicitud['estado'] === $estado;
            });
        }
        return $this->render('solicitud/lista.html.twig', ['solicitudes' => $solicitudes, 'estados' => $estados]);
        //return new JsonResponse(['filtro_estado' => $estado ?? 'ninguno','total' => count($solicitudes),'solicitudes' => $solicitudes,]);
    }

    //Muestra el formulario para crear una nueva solicitud
    #[Route('/solicitudes/nueva', name: 'solicitud_nueva', methods: ['GET'])]
    public function nueva()
    {
        $html = <<<HTML
            <h3>Nueva solicitud</h3>
            <form method="POST" action="/solicitudes/crear">                
                <label>Causante de la solicitud: 
                    <input type="text" name="descripcion" placeholder="Ej. Monitor que parpadea" required>
                </label><br><br>
                
                <button type="submit">Crear solicitud</button>
            </form>
        HTML;

        return new Response($html);
    }

    //Adiciona la nueva solicitud
    #[Route('/solicitudes/crear', name: 'solicitud_crear', methods: ['POST'])]
    public function crear(Request $request)
    {
        $session = $request->getSession();
        $solicitudes = $this->getSolicitudes($session);

        $descripcion = trim((string) $request->request->get('descripcion', ''));
        if ($descripcion === '') {
            return new Response ('Debe tener un titulo', 422);
        }
        $nuevoId = empty($solicitudes) ? 201 : max(array_keys($solicitudes)) + 1;

        $solicitudes[$nuevoId] = ['titulo' => $descripcion, 'estado' => 'abierta'];
        $session->set('listadoDeSolicitudes', $solicitudes);

        return new RedirectResponse('/solicitudes');
    }

    //Muestra la solicitud con el id buscado
    #[Route('/solicitudes/{id}', name: 'solicitud_detalle', methods: ['GET'])]
    public function detalle(int $id, Request $request): Response
    {
        $session = $request->getSession();
        $solicitudes = $this->getSolicitudes($request->getSession());
        $estados = $this->getEstados($request->getSession());

        if (!isset($solicitudes[$id])) {
            return new Response('Solicitud no encontrada', 404);
        }

        return $this->render('solicitud/detalle.html.twig', ['id' => $id, 'solicitud' => $solicitudes[$id], 'estados' => $estados]);
        //return new Response("#$id - $titulo, $estado.");
    }

}