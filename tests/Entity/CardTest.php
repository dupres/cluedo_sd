<?php

declare(strict_types=1);

namespace App\tests\Entity;

use PHPUnit\Framework\TestCase;
use App\Entity\Card;
use App\Enum\CardType;
use PHPUnit\Framework\Attributes\DataProvider;

final class CardTest extends TestCase{
    
    public static function cardTypeProvider():array
    {
        return [
            "Monster is a clue" =>          [CardType::Monster,     true],
            "Place is a clue" =>            [CardType::Place,       true],
            "Suspect is a clue" =>          [CardType::Suspect,     true],
            "Destination is not a clue" =>  [CardType::Destination, false],
            "Item is not a clue" =>         [CardType::Item,        false],
        ];
    }

    #[DataProvider('cardTypeProvider')]
    public function testIsClueReturnsMatchesCardType(CardType $cardType, bool $expected):void
    {
        $card = new Card();
        $card->setType($cardType);
        $this->assertSame($expected, $card->isClue());
    }

    public function testIsClueReturnsFalseWhenTypeIsNull():void{
        $card = new Card();
        $this->assertFalse($card->isClue());
    }

}