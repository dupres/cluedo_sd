<?php

declare(strict_types=1);

namespace App\tests\Entity;

use PHPUnit\Framework\TestCase;
use App\Entity\Game;
use DateTime;
use DateTimeImmutable;
use Exception;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use App\Enum\GameStatus;

final class GameTest extends TestCase{
    
    public function testNewGameDefaultValues():void
    {
        $game = new Game();

        $this->assertNotNull($game->getCreatedAt());
        $this->assertSame(DateTimeImmutable::class, $game->getCreatedAt()::class);
        $this->assertSame(GameStatus::Created, $game->getStatus());
        $this->assertNull($game->getStartedAt());
        $this->assertNull($game->getEndedAt());
    }

    public function testGameStartedValues():void
    {
        $game = new Game();
        $game->start();

        $this->assertNotNull($game->getStartedAt());
        $this->assertSame(DateTimeImmutable::class, $game->getStartedAt()::class);
        $this->assertGreaterThanOrEqual($game->getCreatedAt(), $game->getStartedAt());
        $this->assertNull($game->getEndedAt());
        $this->assertSame(GameStatus::Started, $game->getStatus());
    }
    
    public function testGameCannotBeStartedTwice():void
    {
        $game = new Game();
        $game->start();
        $this->expectException(LogicException::class);
        $game->start();
    }

    public function testGameEndedValues():void
    {
        $game = new Game();
        $game->start();
        $game->end();

        $this->assertNotNull($game->getEndedAt());
        $this->assertSame(DateTimeImmutable::class, $game->getEndedAt()::class);
        $this->assertGreaterThanOrEqual($game->getStartedAt(), $game->getEndedAt());
        $this->assertSame(GameStatus::Ended,$game->getStatus());
    }

    public function testGameCannotBeEndedWhenNotStarted(): void
    {
        $game = new Game();
        $this->expectException(LogicException::class);
        $game->end();
    }

    public function testGameCannotBeEndedTwice(): void
    {
        $game = new Game();
        $game->start();
        $game->end();
        $this->expectException(LogicException::class);
        $game->end();
    }

    public function testStatusFollowsGameLifecycle(): void
    {
        $game = new Game();
        $this->assertSame(GameStatus::Created, $game->getStatus());
        $game->start();
        $this->assertSame(GameStatus::Started, $game->getStatus());
        $game->end();
        $this->assertSame(GameStatus::Ended, $game->getStatus());
    }

    public function testIsFinishedOnlyAfterEnd(): void
    {
        $game = new Game();
        $this->assertFalse($game->isFinished());
        $game->start();
        $this->assertFalse($game->isFinished());
        $game->end();
        $this->assertTrue($game->isFinished());
    }

}