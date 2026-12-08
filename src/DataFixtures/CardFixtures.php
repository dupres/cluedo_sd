<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Card;
use App\Enum\CardType;
use App\Enum\ItemType;

class CardFixtures extends Fixture
{
    public const CARD_DATA = [
        ['fixture_ref'=>'card_1', 'name' => 'Le Clown Fantôme', 'type' => CardType::Monster, 'itemEffect' => null, 'itemType' => null, 'subtitle' => 'clown fantôme'], // monster : name with spaces and accents
        ['fixture_ref'=>'card_2', 'name' => 'le clown fantôme', 'type' => CardType::Monster, 'itemEffect' => null, 'itemType' => null, 'subtitle' => 'clown fantôme minuscule'], // monster :lowercase name
        ['fixture_ref'=>'card_3', 'name' => 'leclownfantôme', 'type' => CardType::Monster, 'itemEffect' => null, 'itemType' => null, 'subtitle' => null], // monster : name without spaces
        ['fixture_ref'=>'card_4', 'name' => 'clownfant', 'type' => CardType::Monster, 'itemEffect' => null, 'itemType' => null, 'subtitle' => 'clown fantôme nom court'], // monster : partial name
        ['fixture_ref'=>'card_5', 'name' => 'L\'épouvantail', 'type' => CardType::Monster, 'itemEffect' => null, 'itemType' => null, 'subtitle' => null], // monster : name with apostrophe and accent
        ['fixture_ref'=>'card_6', 'name' => 'L épouvantail', 'type' => CardType::Monster, 'itemEffect' => null, 'itemType' => null, 'subtitle' => null], // monster : name with space instead of apostrophe
        ['fixture_ref'=>'card_7', 'name' => 'Lepouvantail', 'type' => CardType::Monster, 'itemEffect' => null, 'itemType' => null, 'subtitle' => null], // monster : name without apostrophe and accent 
        ['fixture_ref'=>'card_8', 'name' => 'Château % Lugubre', 'type' => CardType::Place, 'itemEffect' => null, 'itemType' => null, 'subtitle' => null], // place name with accent and joker
        ['fixture_ref'=>'card_9', 'name' => 'manoir hanté', 'type' => CardType::Place, 'itemEffect' => null, 'itemType' => null, 'subtitle' => null], // second place
        ['fixture_ref'=>'card_10', 'name' => 'Piège à souris', 'type' => CardType::Item, 'itemEffect' => "Le joueur le plus proche passe son tour", 'itemType' => ItemType::Trap, 'subtitle' => null], // Item type piège
        ['fixture_ref'=>'card_11', 'name' => 'Scooby snacks', 'type' => CardType::Item, 'itemEffect' => "Rejouez votre tour", 'itemType' => ItemType::Food, 'subtitle' => null], // Item item type nourriture
        ['fixture_ref'=>'card_12', 'name' => 'Loupe', 'type' => CardType::Item, 'itemEffect' => "Regardez une carte au hasard dans la main du joueur de votre choix", 'itemType' => ItemType::Tool, 'subtitle' => null], // Item item type outil
        ['fixture_ref'=>'card_13', 'name' => 'Lampe torche', 'type' => CardType::Item, 'itemEffect' => "La prochaine fois que vous êtes effrayé, ne montrez pas de carte", 'itemType' => ItemType::Tool, 'subtitle' => "Outil pour s'éclairer"], // Item item type outil 2
        ['fixture_ref'=>'card_14', 'name' => 'Château Lugubre', 'type' => CardType::Destination, 'itemEffect' => null, 'itemType' => null, 'subtitle' => null], // Destination
        ['fixture_ref'=>'card_15', 'name' => 'Vieux phare', 'type' => CardType::Destination, 'itemEffect' => null, 'itemType' => null, 'subtitle' => null], // Destination 2
        ['fixture_ref'=>'card_16', 'name' => 'Mr. Wickle', 'type' => CardType::Suspect, 'itemEffect' => null, 'itemType' => null, 'subtitle' => "Conservateur"], // Suspect 1
        ['fixture_ref'=>'card_17', 'name' => 'Mr. Greenway', 'type' => CardType::Suspect, 'itemEffect' => null, 'itemType' => null, 'subtitle' => "Aubergiste"], // Suspect 2
    ];

    public function load(ObjectManager $manager): void
    {
        foreach (self::CARD_DATA as $data) {
            $card = new Card();
            $card->setName($data['name']);
            $card->setType($data['type']);
            $card->setItemEffect($data['itemEffect']);
            $card->setItemType($data['itemType']);
            $card->setSubtitle($data['subtitle']);
            $this->addReference($data['fixture_ref'], $card);
            $manager->persist($card);
        }
        $manager->flush();
    }
}
