<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use App\Repository\UserRepository;
use App\Dto\UserFilter;
use App\Repository\GameRepository;

#[Route('/api/users', name:'api_users_', format:'json')]
class UsersController extends AbstractController
{
    #[Route('', name:'list', methods:['GET'])]
    public function list(UserRepository $userRepository, #[MapQueryString(validationFailedStatusCode:Response::HTTP_BAD_REQUEST)] ?UserFilter $filters = null): JsonResponse
    {
        $users = $userRepository->findByFilters($filters);
        return $this->json($users, 200, [], ['groups'=>'user:read']);
    }

    #[Route('/{id}', name:'show', methods:['GET'], requirements:['id'=>'\d+'])]
    public function show(int $id, UserRepository $userRepository): JsonResponse
    {
        $user = $userRepository->find($id);
        if (!$user){
            return $this->json(['error'=>'User not found'], 404);
        }
        return $this->json($user, 200, [], ['groups'=>'user:read']);
    }
}