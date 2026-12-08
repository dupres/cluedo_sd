<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Character;
use App\Enum\ItemType;

class CharacterFixtures extends Fixture
{
    public const CHARACTER_DATA = [
        ['fixture_ref'=>'character_1', 'name'=>'Scooby Doo', 'favoriteItemType'=>ItemType::Food],
        ['fixture_ref'=>'character_2', 'name'=>'Sammy Rogers', 'favoriteItemType'=>ItemType::Food],
        ['fixture_ref'=>'character_3', 'name'=>'Vera Dinkley', 'favoriteItemType'=>ItemType::Tool],
        ['fixture_ref'=>'character_4', 'name'=>'Fred Jones', 'favoriteItemType'=>ItemType::Trap],
        ['fixture_ref'=>'character_5', 'name'=>'Scrappy Doo', 'favoriteItemType'=>ItemType::Food],
        ['fixture_ref'=>'character_6', 'name'=>'Da%phné \'Blake', 'favoriteItemType'=>ItemType::Food],
    ];
    
    public function load(ObjectManager $manager): void
    {
        foreach(self::CHARACTER_DATA as $data){
            $character = new Character();
            $character->setName($data['name']);
            $character->setFavoriteItemType($data['favoriteItemType']);
            $this->addReference($data['fixture_ref'], $character);
            $manager->persist($character);
        }
        $manager->flush();
    }
}