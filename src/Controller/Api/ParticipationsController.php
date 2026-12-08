<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use PHPUnit\Util\Json;
use App\Repository\ParticipationRepository;
use App\Dto\ParticipationFilter;

#[Route('/api/participations', name:'api_participations_', format: 'json')]
class ParticipationsController extends AbstractController
{
    #[Route('', name:'list', methods: ['GET'])]
    public function list(ParticipationRepository $participationRepository, #[MapQueryString(validationFailedStatusCode:Response::HTTP_BAD_REQUEST)] ?ParticipationFilter $filters=null): JsonResponse
    {
        $participations = $participationRepository->findByFilters($filters);
        return $this->json($participations, 200, [], ['groups'=>'participation:read']);
    }

    #[Route('/{id}', name:'show', methods:['GET'], requirements:['id'=>'\d+'])]
    public function show(int $id, ParticipationRepository $participationRepository): JsonResponse
    {
        $participation = $participationRepository->find($id);
        if (!$participation){
            return $this->json(['error'=>'Participation not found'], 404);
        }
        return $this->json($participation, 200, [], ['groups'=>'participation:read']);
    }
}
