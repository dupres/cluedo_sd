<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use PHPUnit\Util\Json;
use App\Dto\CharacterFilter;
use App\Enum\ItemType;
use App\Repository\CharacterRepository;

#[Route('/api/characters', name:'api_characters_', format:'json')]
class CharactersController extends AbstractController
{
    #[Route('', name:'list',methods: ['GET'])]
    public function list(CharacterRepository $characterRepository, #[MapQueryString(validationFailedStatusCode:Response::HTTP_BAD_REQUEST)] ?CharacterFilter $filters=null): JsonResponse
    {
        $characters = $characterRepository->findByFilters($filters);
        return $this->json($characters, 200, [], ['groups'=>'character:read']);
    }

    #[Route('/{id}', name:'show', methods:['GET'], requirements:['id'=>'\d+'])]
    public function show(int $id, CharacterRepository $characterRepository): JsonResponse
    {
        $character = $characterRepository->find($id);
        if (!$character){
            return $this->json(['error'=>'Character not found'], 404);
        }
        return $this->json($character, 200, [], ['groups'=>'character:read']);
    }
}
