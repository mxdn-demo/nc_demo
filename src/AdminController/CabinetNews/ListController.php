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

class ListController extends AbstractController
{
    function __construct(private CabinetNews $networkNews, private TranslatorInterface $translator)
    {

    }

    #[Route('/cabnews/list', name: 'app_admin_cabnews_list')]
    public function index(Request $request): JsonResponse
    {
        if (!$this->isGranted(User::USER_ROLE_ROOT)) {
            return $this->json( [
                'message' => 'API Method unavailable',
                'code' => Response::HTTP_FORBIDDEN
            ], Response::HTTP_FORBIDDEN);
        }
        $parameters = json_decode($request->getContent(), true); //Параметры запроса
        $filter = $parameters['filter'] ?? [];
        $page = $parameters['page'] ?? null;
        $size = $parameters['size'] ?? null;

        $items = $this->networkNews->list(CabinetNews::LANG_ALL, $filter, $page, $size);
        $allCount = $this->networkNews->list(CabinetNews::LANG_NONE, $filter, $page, $size)[0] ?? [0];

        return $this->json([
            'message' => $this->translator->trans('api.success.ok'),
            'code' => Response::HTTP_OK,
            'items' => $items,
            'count' => count($items),
            'all_count' => reset($allCount) ?? 0
        ], Response::HTTP_OK);
    }
}
