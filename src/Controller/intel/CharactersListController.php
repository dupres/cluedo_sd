<?php

namespace App\Controller\intel;


use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;
use App\Entity\Character;
use App\Repository\CardRepository;
use App\Dto\CharacterFilter;
use App\Repository\CharacterRepository;

class CharactersListController extends AbstractController
{
    #[Route('/intel/characters', name:'intel_characters')]
    public function index(CharacterRepository $characterRepository,#[MapQueryString] ?CharacterFilter $filters = null): Response
    {
        $characters = $characterRepository->findByFilters($filters);

        return $this->render('intel/character/list.html.twig', [
            'characters' => $characters,
            'filters' => $filters??(new CharacterFilter())
        ]);
    }
}