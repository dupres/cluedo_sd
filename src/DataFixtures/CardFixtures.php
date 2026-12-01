<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Card;
use App\Enum\CardType;

class CardFixtures extends Fixture
{
    public const CARD_DATA = [
        ['name' => 'Le Clown Fantôme', 'type' => CardType::Monster, 'itemEffect' => null, 'itemTypeId' => null, 'subtitle' => 'clown fantôme'], // monster : name with spaces and accents
        ['name' => 'le clown fantôme', 'type' => CardType::Monster, 'itemEffect' => null, 'itemTypeId' => null, 'subtitle' => 'clown fantôme minuscule'], // monster :lowercase name
        ['name' => 'leclownfantôme', 'type' => CardType::Monster, 'itemEffect' => null, 'itemTypeId' => null, 'subtitle' => null], // monster : name without spaces
        ['name' => 'clownfant', 'type' => CardType::Monster, 'itemEffect' => null, 'itemTypeId' => null, 'subtitle' => 'clown fantôme nom court'], // monster : partial name
        ['name' => 'L\'épouvantail', 'type' => CardType::Monster, 'itemEffect' => null, 'itemTypeId' => null, 'subtitle' => null], // monster : name with apostrophe and accent
        ['name' => 'L épouvantail', 'type' => CardType::Monster, 'itemEffect' => null, 'itemTypeId' => null, 'subtitle' => null], // monster : name with space instead of apostrophe
        ['name' => 'Lepouvantail', 'type' => CardType::Monster, 'itemEffect' => null, 'itemTypeId' => null, 'subtitle' => null], // monster : name without apostrophe and accent 
        ['name' => 'Château % Lugubre', 'type' => CardType::Place, 'itemEffect' => null, 'itemTypeId' => null, 'subtitle' => null], // place name with accent and joker
        ['name' => 'manoir hanté', 'type' => CardType::Place, 'itemEffect' => null, 'itemTypeId' => null, 'subtitle' => null], // second place
        ['name' => 'Piège à souris', 'type' => CardType::Item, 'itemEffect' => "Le joueur le plus proche passe son tour", 'itemTypeId' => 1, 'subtitle' => null], // Item type piège
        ['name' => 'Scooby snacks', 'type' => CardType::Item, 'itemEffect' => "Rejouez votre tour", 'itemTypeId' => 2, 'subtitle' => null], // Item item type nourriture
        ['name' => 'Loupe', 'type' => CardType::Item, 'itemEffect' => "Regardez une carte au hasard dans la main du joueur de votre choix", 'itemTypeId' => 3, 'subtitle' => null], // Item item type outil
        ['name' => 'Lampe torche', 'type' => CardType::Item, 'itemEffect' => "La prochaine fois que vous êtes effrayé, ne montrez pas de carte", 'itemTypeId' => 3, 'subtitle' => "Outil pour s'éclairer"], // Item item type outil 2
        ['name' => 'Château Lugubre', 'type' => CardType::Destination, 'itemEffect' => null, 'itemTypeId' => null, 'subtitle' => null], // Destination
        ['name' => 'Vieux phare', 'type' => CardType::Destination, 'itemEffect' => null, 'itemTypeId' => null, 'subtitle' => null], // Destination 2
        ['name' => 'Mr. Wickle', 'type' => CardType::Suspect, 'itemEffect' => null, 'itemTypeId' => null, 'subtitle' => "Conservateur"], // Suspect 1
        ['name' => 'Mr. Greenway', 'type' => CardType::Suspect, 'itemEffect' => null, 'itemTypeId' => null, 'subtitle' => "Aubergiste"], // Suspect 2
    ];

    public function load(ObjectManager $manager): void
    {
        // $itemTypeIds :  1 piège, 2 nourriture, 3 outil
        

        foreach (self::CARD_DATA as $data) {
            $card = new Card();
            $card->setName($data['name']);
            $card->setType($data['type']);
            $card->setItemEffect($data['itemEffect']);
            $card->setItemTypeId($data['itemTypeId']);
            $card->setSubtitle($data['subtitle']);

            $manager->persist($card);
        }

        $manager->flush();
    }
}
