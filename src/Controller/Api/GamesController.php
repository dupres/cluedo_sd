<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use PHPUnit\Util\Json;
use App\Repository\GameRepository;
use App\Dto\GameFilter;
use App\Enum\GameStatus;

#[Route('/api/games', name:'api_games_', format: 'json')]
class GamesController extends AbstractController
{
    #[Route('', name:'list', methods: ['GET'])]
    public function list(GameRepository $gameRepository, #[MapQueryString(validationFailedStatusCode:Response::HTTP_BAD_REQUEST)] ?GameFilter $filters=null): JsonResponse
    {
        $games = $gameRepository->findByFilters($filters);
        return $this->json($games, 200,[], ['groups'=>'game:read']);
    }

    #[Route('/{id}', name:'show', methods:['GET'], requirements:['id'=>'\d+'])]
    public function show(int $id, GameRepository $gameRepository): JsonResponse
    {
        $game = $gameRepository->find($id);
        if (!$game){
            return $this->json(['error'=>'Game not found'], 404);
        }
        return $this->json($game, 200,[], ['groups'=>'game:read']);
    }
}
