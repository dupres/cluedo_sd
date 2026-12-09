<?php

namespace App\DataFixtures;

use App\Entity\Collects;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use App\DataFixtures\ParticipationFixtures;
use App\DataFixtures\CardFixtures;

use App\Entity\Participation;
use App\Entity\Card;
use Override;

class CollectsFixtures extends Fixture implements DependentFixtureInterface
{
    public const LIST = [
        ['fixture_ref' => 'collects_1', 'participation_ref' => 'participation_2', 'card_ref' => 'card_1', 'acquisition_round' => 0],
        ['fixture_ref' => 'collects_2', 'participation_ref' => 'participation_6', 'card_ref' => 'card_3', 'acquisition_round' => 5],
        ['fixture_ref' => 'collects_3', 'participation_ref' => 'participation_6', 'card_ref' => 'card_1', 'acquisition_round' => 10],
        ['fixture_ref' => 'collects_4', 'participation_ref' => 'participation_9', 'card_ref' => 'card_4', 'acquisition_round' => 0],
        ['fixture_ref' => 'collects_5', 'participation_ref' => 'participation_5', 'card_ref' => 'card_5', 'acquisition_round' => 5],
    ];

    public function load(ObjectManager $manager):void{
        foreach(self::LIST as $data){
            $collects = new Collects();

            $collects->setAcquisitionRound($data['acquisition_round']);

            $collects->setParticipation($this->getReference($data['participation_ref'], Participation::class));
            $collects->setCard($this->getReference($data['card_ref'], Card::class));

            $this->addReference($data['fixture_ref'], $collects);
            $manager->persist($collects);
        }
        $manager->flush();
    }
    #[Override]
    public function getDependencies(): array
    {
        return [
            ParticipationFixtures::class,
            CardFixtures::class
        ];
    }
}