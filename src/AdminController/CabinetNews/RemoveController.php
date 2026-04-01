<?php

namespace App\AdminController\CabinetNews;

use App\Entity\User;
use App\Service\CabinetNews;
use App\Service\NetworkNews;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

class RemoveController extends AbstractController
{
    function __construct(private CabinetNews $networkNews, private TranslatorInterface $translator)
    {

    }

    #[Route('/cabnews/remove', name: 'app_admin_cabnews_remove')]
    public function index(Request $request): JsonResponse
    {
        if (!$this->isGranted(User::USER_ROLE_ROOT)) {
            return $this->json( [
                'message' => 'API Method unavailable',
                'code' => Response::HTTP_FORBIDDEN
            ], Response::HTTP_FORBIDDEN);
        }
        $parameters = json_decode($request->getContent(), true); //Параметры запроса

        $args = [];
        if (($parameters['id'] ?? 0) > 0) {
            $args['id'] = $parameters['id'];
        }

        if (count($args) < 1) {
            return $this->json([
                'message' => $this->translator->trans('api.error.bad_request'),
                'code' => Response::HTTP_BAD_REQUEST,
            ], Response::HTTP_BAD_REQUEST);
        }

        $isRemoveElement = $this->networkNews->remove(...$args);

        return new JsonResponse(
            [
                'message' => $this->translator->trans('api.success.ok'),
                'code' => Response::HTTP_OK,
                'result' => $isRemoveElement
            ],
            Response::HTTP_OK
        );

    }
}
