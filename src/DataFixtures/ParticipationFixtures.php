<?php

namespace App\DataFixtures;

use App\Entity\Participation;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use App\DataFixtures\GameFixtures;
use App\DataFixtures\CharacterFixtures;
use App\DataFixtures\UserFixtures;

use App\Entity\User;
use App\Entity\Character;
use App\Entity\Game;


class ParticipationFixtures extends Fixture implements DependentFixtureInterface
{
    public const LIST = [
        // --- Game 1: created, 4 players, not started -> every stat is empty
        ['fixture_ref' => 'participation_1', 'user_ref' => 'user_1', 'character_ref' => 'character_1', 'game_ref' => 'game_1', 'isBot' => false, 'playOrder' => 1, 'hasWon' => false, 'eliminatedRound' => null, 'cardsAcquired' => 0, 'hypothesesCount' => 0, 'cardsShown' => 0, 'cardsViewed' => 0, 'distanceWalked' => 0, 'destinationsReached' => 0],
        ['fixture_ref' => 'participation_2', 'user_ref' => 'user_2', 'character_ref' => 'character_2', 'game_ref' => 'game_1', 'isBot' => false, 'playOrder' => 2, 'hasWon' => false, 'eliminatedRound' => null, 'cardsAcquired' => 0, 'hypothesesCount' => 0, 'cardsShown' => 0, 'cardsViewed' => 0, 'distanceWalked' => 0, 'destinationsReached' => 0],
        ['fixture_ref' => 'participation_3', 'user_ref' => 'bot_1', 'character_ref' => 'character_3', 'game_ref' => 'game_1', 'isBot' => true,  'playOrder' => 3, 'hasWon' => false, 'eliminatedRound' => null, 'cardsAcquired' => 0, 'hypothesesCount' => 0, 'cardsShown' => 0, 'cardsViewed' => 0, 'distanceWalked' => 0, 'destinationsReached' => 0],
        ['fixture_ref' => 'participation_4', 'user_ref' => 'bot_2', 'character_ref' => 'character_4', 'game_ref' => 'game_1', 'isBot' => true,  'playOrder' => 4, 'hasWon' => false, 'eliminatedRound' => null, 'cardsAcquired' => 0, 'hypothesesCount' => 0, 'cardsShown' => 0, 'cardsViewed' => 0, 'distanceWalked' => 0, 'destinationsReached' => 0],
 
        // --- Game 2: created, 2 players, not started
        ['fixture_ref' => 'participation_5', 'user_ref' => 'user_3', 'character_ref' => 'character_5', 'game_ref' => 'game_2', 'isBot' => false, 'playOrder' => 1, 'hasWon' => false, 'eliminatedRound' => null, 'cardsAcquired' => 0, 'hypothesesCount' => 0, 'cardsShown' => 0, 'cardsViewed' => 0, 'distanceWalked' => 0, 'destinationsReached' => 0],
        ['fixture_ref' => 'participation_6', 'user_ref' => 'bot_3', 'character_ref' => 'character_6', 'game_ref' => 'game_2', 'isBot' => true,  'playOrder' => 2, 'hasWon' => false, 'eliminatedRound' => null, 'cardsAcquired' => 0, 'hypothesesCount' => 0, 'cardsShown' => 0, 'cardsViewed' => 0, 'distanceWalked' => 0, 'destinationsReached' => 0],
 
        // --- Game 3: in progress, 3 players, 3 rounds played -> no winner yet, one player already eliminated
        ['fixture_ref' => 'participation_7', 'user_ref' => 'user_4', 'character_ref' => 'character_1', 'game_ref' => 'game_3', 'isBot' => false, 'playOrder' => 1, 'hasWon' => false, 'eliminatedRound' => null, 'cardsAcquired' => 2, 'hypothesesCount' => 1, 'cardsShown' => 1, 'cardsViewed' => 1, 'distanceWalked' => 9,  'destinationsReached' => 1],
        ['fixture_ref' => 'participation_8', 'user_ref' => 'user_5', 'character_ref' => 'character_2', 'game_ref' => 'game_3', 'isBot' => false, 'playOrder' => 2, 'hasWon' => false, 'eliminatedRound' => 3,    'cardsAcquired' => 1, 'hypothesesCount' => 2, 'cardsShown' => 0, 'cardsViewed' => 2, 'distanceWalked' => 6,  'destinationsReached' => 0], // eliminated on the last round played (boundary)
        ['fixture_ref' => 'participation_9', 'user_ref' => 'bot_4', 'character_ref' => 'character_3', 'game_ref' => 'game_3', 'isBot' => true,  'playOrder' => 3, 'hasWon' => false, 'eliminatedRound' => null, 'cardsAcquired' => 3, 'hypothesesCount' => 0, 'cardsShown' => 2, 'cardsViewed' => 0, 'distanceWalked' => 12, 'destinationsReached' => 2],
 
        // --- Game 4: ended, 5 players, 12 rounds -> one winner
        ['fixture_ref' => 'participation_10', 'user_ref' => 'user_6', 'character_ref' => 'character_4', 'game_ref' => 'game_4', 'isBot' => false, 'playOrder' => 1, 'hasWon' => true,  'eliminatedRound' => null, 'cardsAcquired' => 8, 'hypothesesCount' => 5, 'cardsShown' => 4, 'cardsViewed' => 6, 'distanceWalked' => 41, 'destinationsReached' => 5], // winner
        ['fixture_ref' => 'participation_11', 'user_ref' => 'user_7', 'character_ref' => 'character_5', 'game_ref' => 'game_4', 'isBot' => false, 'playOrder' => 2, 'hasWon' => false, 'eliminatedRound' => 1,    'cardsAcquired' => 0, 'hypothesesCount' => 1, 'cardsShown' => 0, 'cardsViewed' => 0, 'distanceWalked' => 2,  'destinationsReached' => 0], // eliminated on the first round (boundary)
        ['fixture_ref' => 'participation_12', 'user_ref' => 'bot_1', 'character_ref' => 'character_6', 'game_ref' => 'game_4', 'isBot' => true,  'playOrder' => 3, 'hasWon' => false, 'eliminatedRound' => 5,    'cardsAcquired' => 4, 'hypothesesCount' => 3, 'cardsShown' => 2, 'cardsViewed' => 3, 'distanceWalked' => 14, 'destinationsReached' => 2],
        ['fixture_ref' => 'participation_13', 'user_ref' => 'bot_2', 'character_ref' => 'character_1', 'game_ref' => 'game_4', 'isBot' => true,  'playOrder' => 4, 'hasWon' => false, 'eliminatedRound' => null, 'cardsAcquired' => 6, 'hypothesesCount' => 4, 'cardsShown' => 5, 'cardsViewed' => 4, 'distanceWalked' => 38, 'destinationsReached' => 4], // still in game when the winner won
        ['fixture_ref' => 'participation_14', 'user_ref' => 'user_1', 'character_ref' => 'character_2', 'game_ref' => 'game_4', 'isBot' => false, 'playOrder' => 5, 'hasWon' => false, 'eliminatedRound' => 12,   'cardsAcquired' => 7, 'hypothesesCount' => 6, 'cardsShown' => 3, 'cardsViewed' => 5, 'distanceWalked' => 40, 'destinationsReached' => 5], // eliminated on the last round (boundary)
 
        // --- Game 5: ended, 4 players, 15 rounds -> one winner, who is a bot
        ['fixture_ref' => 'participation_15', 'user_ref' => 'user_2', 'character_ref' => 'character_1', 'game_ref' => 'game_5', 'isBot' => false, 'playOrder' => 1, 'hasWon' => false, 'eliminatedRound' => 10,   'cardsAcquired' => 5, 'hypothesesCount' => 4, 'cardsShown' => 3, 'cardsViewed' => 4, 'distanceWalked' => 30, 'destinationsReached' => 3],
        ['fixture_ref' => 'participation_16', 'user_ref' => 'bot_3', 'character_ref' => 'character_2', 'game_ref' => 'game_5', 'isBot' => true,  'playOrder' => 2, 'hasWon' => true,  'eliminatedRound' => null, 'cardsAcquired' => 9, 'hypothesesCount' => 7, 'cardsShown' => 6, 'cardsViewed' => 8, 'distanceWalked' => 52, 'destinationsReached' => 6], // winner, bot
        ['fixture_ref' => 'participation_17', 'user_ref' => 'user_3', 'character_ref' => 'character_3', 'game_ref' => 'game_5', 'isBot' => false, 'playOrder' => 3, 'hasWon' => false, 'eliminatedRound' => null, 'cardsAcquired' => 6, 'hypothesesCount' => 2, 'cardsShown' => 4, 'cardsViewed' => 2, 'distanceWalked' => 35, 'destinationsReached' => 4],
        ['fixture_ref' => 'participation_18', 'user_ref' => 'bot_4', 'character_ref' => 'character_4', 'game_ref' => 'game_5', 'isBot' => true,  'playOrder' => 4, 'hasWon' => false, 'eliminatedRound' => 5,    'cardsAcquired' => 2, 'hypothesesCount' => 2, 'cardsShown' => 1, 'cardsViewed' => 1, 'distanceWalked' => 14, 'destinationsReached' => 1],
    ];
    public function load(ObjectManager $manager): void
    {
        foreach(self::LIST as $data){
            $participation = new Participation();

            $participation->setIsBot($data['isBot']);
            $participation->setPlayOrder($data['playOrder']);
            $participation->setHasWon($data['hasWon']);
            $participation->setEliminatedRound($data['eliminatedRound']);
            $participation->setCardsAcquired($data['cardsAcquired']);
            $participation->setHypothesesCount($data['hypothesesCount']);
            $participation->setCardsShown($data['cardsShown']);
            $participation->setCardsViewed($data['cardsViewed']);
            $participation->setDistanceWalked($data['distanceWalked']);
            $participation->setDestinationsReached($data['destinationsReached']);
            
            $participation->setUser($this->getReference($data['user_ref'], User::class));
            $participation->setUserCharacter($this->getReference($data['character_ref'], Character::class));
            $participation->setGame($this->getReference($data['game_ref'], Game::class));

            $this->addReference($data['fixture_ref'], $participation);
            $manager->persist($participation);
        }
        $manager->flush();
    }
    
    public function getDependencies(): array
    {
        return [
            GameFixtures::class,
            CharacterFixtures::class,
            UserFixtures::class,
        ];
    }
}