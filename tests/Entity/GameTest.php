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
use Symfony\Component\Clock\Test\ClockSensitiveTrait;
use Symfony\Component\Clock\Clock;

final class GameTest extends TestCase{

    use ClockSensitiveTrait;
    
    public function testNewGameDefaultValues():void
    {
        $game = new Game();

        $this->assertNotNull($game->getCreatedAt());
        dump($game->getCreatedAt());
        $this->assertInstanceOf(DateTimeImmutable::class, $game->getCreatedAt());
        $this->assertSame(GameStatus::Created, $game->getStatus());
        $this->assertNull($game->getStartedAt());
        $this->assertNull($game->getEndedAt());
    }

    public function testGameStartedValues():void
    {      
        static::mockTime(new DateTimeImmutable("2000-01-01 00:00:00"));
        $game = new Game();
        Clock::get()->sleep(100);
        $game->start();

        $this->assertNotNull($game->getStartedAt());
        $this->assertInstanceOf(DateTimeImmutable::class, $game->getStartedAt());
        $this->assertGreaterThanOrEqual($game->getCreatedAt(), $game->getStartedAt());
        $this->assertEquals(Clock::get()->now(), $game->getStartedAt());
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
        static::mockTime(new DateTimeImmutable("2000-01-01 00:00:00"));
        $game = new Game();
        Clock::get()->sleep(100);
        $game->start();
        Clock::get()->sleep(100);
        $game->end();

        $this->assertNotNull($game->getEndedAt());
        $this->assertInstanceOf(DateTimeImmutable::class, $game->getEndedAt());
        $this->assertGreaterThanOrEqual($game->getStartedAt(), $game->getEndedAt());
        $this->assertEquals(Clock::get()->now(), $game->getEndedAt());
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

    public function testNewGameCreatedHasCorrectValues(): void
    {
        $createTime = new DateTimeImmutable("2000-01-01 00:00:00");
        static::mockTime($createTime);
        $game = new Game();
        $this->assertEquals($createTime, $game->getCreatedAt());
        $this->assertSame(GameStatus::Created, $game->getStatus());
        $this->assertNull($game->getStartedAt());
        $this->assertNull($game->getEndedAt());
    }

    public function testGameInstantaneouslyEndedHasCorrectTimeValues(): void
    {
        static::mockTime(new DateTimeImmutable("2000-01-01 00:00:00"));
        $game = new Game();
        $game->start();
        $game->end();
        $this->assertSame(GameStatus::Ended, $game->getStatus());
        $this->assertEquals(Clock::get()->now(), $game->getCreatedAt());
        $this->assertEquals(Clock::get()->now(), $game->getStartedAt());
        $this->assertEquals(Clock::get()->now(), $game->getEndedAt());
    }

    public function testGameEndYearAfter(): void
    {
        static::mockTime(new DateTimeImmutable("2000-12-31 23:59:59"));
        $game = new Game();
        $game->start();
        Clock::get()->sleep(100);
        $game->end();
        $this->assertSame(GameStatus::Ended, $game->getStatus());
        $this->assertEquals(Clock::get()->now(), $game->getEndedAt());
        $this->assertGreaterThanOrEqual($game->getCreatedAt(), $game->getStartedAt());
        $this->assertGreaterThanOrEqual($game->getStartedAt(), $game->getEndedAt());
    }
}