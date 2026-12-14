<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\CharacterPower;
use App\Enum\ItemType;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Override;
use App\Entity\Character;

class CharacterPowerFixtures extends Fixture implements DependentFixtureInterface
{
    public const LIST = [
        ['fixture_ref'=>'characterPower_1', 'code'=>'glouton', 'name'=>'Glouton', 'description'=>'Objet fétiche : pioche 2 cartes supplémentaires au lieu d\'une.', 'characters'=>['character_1','character_2']],
        ['fixture_ref'=>'characterPower_2', 'code'=>'flair_de_detective', 'name'=>'flair_de détective', 'description'=>'', 'characters'=>['character_1']],
        ['fixture_ref'=>'characterPower_3', 'code'=>'jinkies', 'name'=>'Jinkies%!', 'description'=>'', 'characters'=>['character_3']],
        ['fixture_ref'=>'characterPower_4', 'code'=>'jinkies2', 'name'=>'jinkies%!', 'description'=>'', 'characters'=>['character_3']], // Code similar, different
        ['fixture_ref'=>'characterPower_5', 'code'=>'ca_alors', 'name'=>'Ca_alors !', 'description'=>'', 'characters'=>['character_6']],
        ['fixture_ref'=>'characterPower_6', 'code'=>'scoob_t_es_ou', 'name'=>'Scoob, t\'es où ?', 'description'=>'', 'characters'=>['character_2']],
    ];
    
    public function load(ObjectManager $manager): void
    {
        foreach(self::LIST as $data){
            $characterPower = new CharacterPower();
            $characterPower->setName($data['name']);
            $characterPower->setCode($data['code']);
            $characterPower->setDescription($data['description']);

            foreach($data['characters'] as $characterRef){
                $characterPower->addCharacter($this->getReference($characterRef, Character::class));
            }

            $this->addReference($data['fixture_ref'], $characterPower);
            $manager->persist($characterPower);
        }
        $manager->flush();
    }

    #[Override]
    public function getDependencies(): array
    {
        return [
            CharacterFixtures::class
        ];
    }
}