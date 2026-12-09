<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use App\Repository\CollectsRepository;
use App\Dto\CollectsFilter;

#[Route('/api/collects', name:'api_collects_',format:'json')]
class CollectsController extends AbstractController
{
    #[Route('', name:'list', methods:['GET'])]
    public function list(CollectsRepository $collectsRepository, #[MapQueryString(validationFailedStatusCode:Response::HTTP_BAD_REQUEST)] ?CollectsFilter $filters=null ): JsonResponse
    {
        $collects = $collectsRepository->findByFilters($filters);
        return $this->json($collects, 200, [], ['groups'=>'collects:read']);
    }

    #[Route('/{id}', name:'show', methods:['GET'], requirements:['id'=>'\d+'])]
    public function show(int $id, CollectsRepository $collectsRepository):JsonResponse
    {
        $collects = $collectsRepository->find($id);
        if (!$collects){
            return $this->json(['error'=>'Collects not found'], 404);
        }
        return $this->json($collects, 200, [], ['groups'=>'collects:read']);
    }
}