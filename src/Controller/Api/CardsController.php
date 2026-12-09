<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use App\Repository\CardRepository;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Dto\CardFilter;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use App\Enum\CardType;
use App\Enum\ItemType;
use PHPUnit\Util\Json;

#[Route('/api/cards', name:'api_cards_', format: 'json')]
class CardsController extends AbstractController
{
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(CardRepository $cardRepository, #[MapQueryString(validationFailedStatusCode: Response::HTTP_BAD_REQUEST)] ?CardFilter $filters=null): JsonResponse
    {
        $cards = $cardRepository->findByFilters($filters);
        return $this->json($cards, 200, [], ['groups'=>['card:read']]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'], requirements: ['id'=>'\d+'])]
    public function show(int $id, CardRepository $cardRepository): JsonResponse
    {
        $card = $cardRepository->find($id);
        if (!$card) {
            return $this->json(['error' => 'Card not found'], 404);
        }
        return $this->json($card, 200, [], ['groups'=>['card:read']]);
    }

    #[Route('/types', name:'types', methods: ['GET'])]
    public function types(): JsonResponse
    {
        return $this->json(CardType::cases());
    }

    #[Route('/item-types', name:'itemtypes', methods: ['GET'])]
    public function itemtypes(): JsonResponse
    {
        return $this->json(ItemType::cases());
    }

}