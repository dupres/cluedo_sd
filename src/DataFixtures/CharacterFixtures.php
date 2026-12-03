<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Character;
use App\Enum\ItemType;

class CharacterFixtures extends Fixture
{
    public const CHARACTER_DATA = [
        ['name'=>'Scooby Doo', 'favoriteItemType'=>ItemType::Food],
        ['name'=>'Sammy Rogers', 'favoriteItemType'=>ItemType::Food],
        ['name'=>'Vera Dinkley', 'favoriteItemType'=>ItemType::Tool],
        ['name'=>'Fred Jones', 'favoriteItemType'=>ItemType::Trap],
        ['name'=>'Scrappy Doo', 'favoriteItemType'=>ItemType::Food],
        ['name'=>'Da%phné \'Blake', 'favoriteItemType'=>ItemType::Food],
    ];
    
    public function load(ObjectManager $manager): void
    {
        foreach(self::CHARACTER_DATA as $data){
            $character = new Character();
            $character->setName($data['name']);
            $character->setFavoriteItemType($data['favoriteItemType']);
            $manager->persist($character);
        }
        $manager->flush();
    }
}