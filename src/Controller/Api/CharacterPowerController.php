<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use PHPUnit\Util\Json;
use App\Dto\CharacterPowerFilter;
use App\Repository\CharacterPowerRepository;

#[Route('/api/characterpowers', name:'api_characterpowers_', format:'json')]
class CharacterPowerController extends AbstractController
{
    #[Route('', name:'list',methods: ['GET'])]
    public function list(CharacterPowerRepository $characterPowerRepository, #[MapQueryString(validationFailedStatusCode:Response::HTTP_BAD_REQUEST)] ?CharacterPowerFilter $filters=null): JsonResponse
    {
        $characterPowers = $characterPowerRepository->findByFilters($filters);
        return $this->json($characterPowers, 200, [], ['groups'=>'characterpower:read']);
    }

    #[Route('/{id}', name:'show', methods:['GET'], requirements:['id'=>'\d+'])]
    public function show(int $id, CharacterPowerRepository $characterPowerRepository): JsonResponse
    {
        $characterPower = $characterPowerRepository->find($id);
        if (!$characterPower){
            return $this->json(['error'=>'Character power not found'], 404);
        }
        return $this->json($characterPower, 200, [], ['groups'=>'characterpower:read']);
    }
}
