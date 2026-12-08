<?php

namespace App\DataFixtures;

use App\Entity\Game;
use App\Enum\GameStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\Clock\Clock;
use Symfony\Component\Clock\MockClock;
use Symfony\Component\Clock\NativeClock;

class GameFixtures extends Fixture
{
    public const LIST = [
        // Created, not started yet: startedAt and endedAt stay null
        ['fixture_ref'=>'game_1', 'playersCount' => 4, 'rounds' => 0, 'gameStatus' => GameStatus::Created, 'createdAt' => '2026-01-10 18:00:00', 'startedAt' => null, 'endedAt' => null],
        // Second created game, same status, to test a filter returning several results
        ['fixture_ref'=>'game_2', 'playersCount' => 2, 'rounds' => 0, 'gameStatus' => GameStatus::Created, 'createdAt' => '2026-02-03 14:30:00', 'startedAt' => null, 'endedAt' => null],
        // In progress: started, no end date
        ['fixture_ref'=>'game_3', 'playersCount' => 3, 'rounds' => 3, 'gameStatus' => GameStatus::Started, 'createdAt' => '2026-01-15 20:00:00', 'startedAt' => '2026-01-15 20:05:00', 'endedAt' => null],
        // Ended, created the same day as the previous one, just before midnight, and ending after midnight
        ['fixture_ref'=>'game_4', 'playersCount' => 5, 'rounds' => 12, 'gameStatus' => GameStatus::Ended, 'createdAt' => '2026-01-15 23:30:00', 'startedAt' => '2026-01-15 23:40:00', 'endedAt' => '2026-01-16 00:25:00'],
        // Ended across the year change
        ['fixture_ref'=>'game_5', 'playersCount' => 4, 'rounds' => 15, 'gameStatus' => GameStatus::Ended, 'createdAt' => '2026-12-31 22:00:00', 'startedAt' => '2026-12-31 22:10:00', 'endedAt' => '2027-01-01 00:15:00'],
    ];

    public function load(ObjectManager $manager): void
    {
        try {
            foreach (self::LIST as $data) {
                Clock::set(new MockClock($data['createdAt']));
                $game = new Game();
                $game->setPlayersCount($data['playersCount']);
                $game->setRounds($data['rounds']);

                if (in_array($data['gameStatus'], [GameStatus::Started, GameStatus::Ended], true)) {
                    Clock::set(new MockClock($data['startedAt']));
                    $game->start();
                }

                if ($data['gameStatus'] === GameStatus::Ended) {
                    Clock::set(new MockClock($data['endedAt']));
                    $game->end();
                }

                $this->addReference($data['fixture_ref'], $game);
                $manager->persist($game);
            }

            $manager->flush();
        } finally {
            // Restore the real clock, even if something above fails
            Clock::set(new NativeClock());
        }
    }
}