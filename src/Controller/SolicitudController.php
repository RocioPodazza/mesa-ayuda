<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;

final class SolicitudController
{
    //Listado de las solicitudes - provisional
    private function getSolicitudes(SessionInterface $session): array
    {
        if (!$session->has('solicitudes')) {
            $session->set('solicitudes', [
                201 => 'Impresora no enciende',
                202 => 'Computadora rota',
                203 => 'Sistema caido',
                204 => 'Teclado no funciona',
                205 => 'Monitor titila',
                206 => 'Documentación faltante'
            ]);
        }

        return $session->get('solicitudes');
    }

    //Muestra las solicitudes existentes
    #[Route('/solicitudes', name: 'solicitud_lista', methods: ['GET'])]
    public function lista(Request $request): Response
    {
        $solicitudes = $this->getSolicitudes($request->getSession());
        $html = "<h3>Listado de solicitudes</h3><ul>";
        foreach ($solicitudes as $id => $titulo) {
            $html .= "<p>$id - $titulo</p>";
        }
        return new Response($html);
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

        $descripcion = $request->request->get('descripcion');
        $nuevoId = empty($solicitudes) ? 201 : max(array_keys($solicitudes)) + 1;

        $solicitudes[$nuevoId] = "$descripcion";
        $session->set('solicitudes', $solicitudes);

        return new RedirectResponse('/solicitudes');
    }

    //Muestra la solicitud con el id buscado
    #[Route('/solicitudes/{id}', name: 'solicitud_detalle', methods: ['GET'])]
    public function detalle(int $id): Response
    {
        if (!isset($solicitudes[$id])) {
            return new Response('Solicitud no encontrada', 404);
        }
        return new Response("#$id - {$solicitudes[$id]}");
    }

}