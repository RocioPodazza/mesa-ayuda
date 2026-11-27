<?php
//Semana 5 - controller que contiene todo (mal)
namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

use App\Service\RegistroSolicitudService;
use App\Exception\ReglaNegocioException;
use App\Repository\SolicitudRepository;
use App\Service\CierreSolicitudService;
use App\Service\Notificador\Notificador;

final class SolicitudController extends AbstractController
{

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
    public function lista(Request $request, SolicitudRepository $repository): Response
    {
        $solicitudes = $repository->findAll();
        $estados = $this->getEstados($request->getSession());
        $estado = $request->query->get('estado');
        //Si se ingreso un estado = /solicitudes?estado=abierta
        if ($estado !== null && $estado !== '') {
            $solicitudes = array_filter($solicitudes, fn($s) => $s['estado'] === $estado);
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
                    <input type="text" name="titulo" placeholder="Ej. Monitor roto" required>
                </label><br><br>
                <label>Descripción:
                    <input type="text" name="descripcion" placeholder="Ej. El monitor parpadea al encenderlo" required>
                </label><br><br>
                
                <button type="submit">Crear solicitud</button>
            </form>
        HTML;

        return new Response($html);
    }

    //Adiciona la nueva solicitud
    /**#[Route('/solicitudes/crear', name: 'solicitud_crear', methods: ['POST'])]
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
    }**/

    //Crear la solicitud
    #[Route('/solicitudes/crear', name: 'solicitud_crear', methods: ['POST'])]
    public function crear(RegistroSolicitudService $service, Request $request): Response
    {
        try {
            //[$id, $mensaje] = $service->registrar (trim((string) $request->request->get('titulo', '')), trim((string) $request->request->get('descripcion', '')));
            $id = $service->registrar (trim((string) $request->request->get('titulo')), trim((string) $request->request->get('descripcion')));
        } catch (ReglaNegocioException $e) {
            return new JsonResponse(['ok' => false, 'mensaje' => $e->getMessage()], 422);
        }
        //$this->addFlash('success', $mensaje); 
        return new RedirectResponse('/solicitudes');
    }

    //Cierra una notificacion
    #[Route('/solicitudes/cerrar/{id}', name: 'solicitud_cerrar', methods: ['POST'])]
    public function cerrar(CierreSolicitudService $service, int $id): Response
    {
        try {
            $mensaje = $service->cerrar($id);
        } catch (ReglaNegocioException $e) {
            return new JsonResponse(['ok' => false, 'mensaje' => $e->getMessage()], 422);
        }

        $this->addFlash('success', $mensaje);
        return new RedirectResponse('/solicitudes');
    }

    //Muestra la solicitud con el id buscado
    #[Route('/solicitudes/{id}', name: 'solicitud_detalle', methods: ['GET'])]
    public function detalle(int $id, Request $request, SolicitudRepository $repository): Response
    {
        $solicitud = $repository->findById($id);

        if (!$solicitud) {
            return new Response('Solicitud no encontrada', 404);
        }

        return $this->render('solicitud/detalle.html.twig', ['id' => $id, 'solicitud' => $solicitud]);
    }

}