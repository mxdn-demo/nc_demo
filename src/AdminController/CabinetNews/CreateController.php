<?php

namespace App\AdminController\CabinetNews;

use App\Entity\User;
use App\Service\CabinetNews;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

class CreateController extends AbstractController
{
    function __construct(private CabinetNews $networkNews, private TranslatorInterface $translator)
    {

    }

    #[Route('/cabnews/create', name: 'app_admin_cabnews_create')]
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
        if (mb_strlen($parameters['title_ru'] ?? '') > 0) {
            $args['title_ru'] = $parameters['title_ru'];
        }
        if (mb_strlen($parameters['title_en'] ?? '') > 0) {
            $args['title_en'] = $parameters['title_en'];
        }
        if (mb_strlen($parameters['text_ru'] ?? '') > 0) {
            $args['text_ru'] = $parameters['text_ru'];
        }
        if (mb_strlen($parameters['text_en'] ?? '') > 0) {
            $args['text_en'] = $parameters['text_en'];
        }
        if (mb_strlen($parameters['image'] ?? '') > 0) {
            $args['image'] = $parameters['image'];
        }

        if (count($args) < 5) {
            return $this->json([
                'message' => $this->translator->trans('api.error.bad_request'),
                'code' => Response::HTTP_BAD_REQUEST,
            ], Response::HTTP_BAD_REQUEST);
        }

        $newsElement = $this->networkNews->add(...$args);

        return new JsonResponse(
            [
                'message' => $this->translator->trans('api.success.ok'),
                'code' => Response::HTTP_OK,
                'result' => ['item' =>
                    [
                        'id' => $newsElement->getId(),
                        'added' => $newsElement->getAdded()->getTimestamp(),
                        'title_ru' => $newsElement->getTitleRu(),
                        'title_en' => $newsElement->getTitleEn(),
                        'text_ru' => $newsElement->getTextRu(),
                        'text_en' => $newsElement->getTextEn(),
                        'image' => $newsElement->getImage()
                    ]
                ]
            ],
            Response::HTTP_OK
        );

    }
}
