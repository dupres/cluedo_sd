<?php

namespace App\tests\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use App\DataFixtures\GameFixtures;
use App\Entity\Game;
use App\Repository\GameRepository;
use App\Enum\GameStatus;
use Override;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use PHPUnit\Framework\Attributes\DataProvider;

class GamesControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    #[Override]
    public function setUp(): void
    {
        $this->client = static::createClient();
    }

    // =========================================
    // Test /api/games endpoint
    // =========================================

        public function testGamesListReturnsSuccess(): void
        {
            $this->client->request('GET', '/api/games');
            $this->assertResponseIsSuccessful();
            $this->assertResponseHeaderSame('Content-Type', 'application/json');
        }

        public function testGamesListReturnsAllGamesWithExpectedShapes(): void
        {
            $this->client->request('GET','/api/games');
            $responseData = json_decode($this->client->getResponse()->getContent(), true);

            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);
            $this->assertCount(count(GameFixtures::LIST), $responseData);

            $allowedGameStatus = [];
            foreach(GameStatus::cases() as $status){
                $allowedGameStatus[] = $status->value;
            }
            // $expectedColumns = ['endedAt','finished','id','participations','playersCount','rounds','startedAt','status'];
            $expectedColumns = ['createdAt','endedAt','id','playersCount','rounds','startedAt','status','participations'];
            foreach($responseData as $data){
                $this->assertEqualsCanonicalizing($expectedColumns, array_keys($data));
                $this->assertContains($data['status'], $allowedGameStatus);

                $this->assertIsInt($data['id']);
                if ($data['participations']!==null)
                    $this->assertIsArray($data['participations']);
                $this->assertIsInt($data['playersCount']);
                $this->assertIsString($data['status']);
                $this->assertIsString($data['createdAt']);
                if ($data['startedAt']!==null)
                    $this->assertIsString($data['startedAt']);
                if ($data['endedAt']!==null)
                    $this->assertIsString($data['endedAt']);
                if ($data['finished']!==null)
                    $this->assertIsBool($data['finished']);
                if ($data['rounds']!==null)
                    $this->assertIsInt($data['rounds']);
            }
        }
        
        public static function gameParametersNameProvider():array
        {
            return [['createdAt'],['endedAt'],['finished'],['id'],['participations'],['playersCount'],['rounds'],['startedAt'],['status']];
        }
        #[DataProvider('gameParametersNameProvider')]
        public function testGamesListFilteredByNullFilterReturnsBadRequest(string $gameParameterName): void
        {
            $this->client->request('GET','/api/games?'.$gameParameterName."=");
            $this->assertResponseStatusCodeSame(400, "Parameter ".$gameParameterName." null must return 400 Bad Request, ".$this->client->getResponse()->getStatusCode()." returned");
        }

        // playersCount
        public function testGamesListFilteredByPlayersCountReturnsFilteredResults():void
        {
            $this->client->request('GET','/api/games?playersCount=4');
            $responseData = json_decode($this->client->getResponse()->getContent(), true);

            $this->assertResponseIsSuccessful();
            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);
            foreach($responseData as $data){
                $this->assertSame(4, $data['playersCount']);
            }
        }

        public function testGamesListFilteredByNegativePlayersCountReturnsBadRequest():void
        {
            $this->client->request('GET','/api/games?playersCount=-1');
            $this->assertResponseStatusCodeSame(400);
        }

        // status
        public function testGamesListFilteredByStatusReturnsFilteredResults():void
        {
            $this->client->request('GET','/api/games?status=created');
            $responseData = json_decode($this->client->getResponse()->getContent(), true);

            $this->assertResponseIsSuccessful();
            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);
            foreach($responseData as $data){
                $this->assertSame(GameStatus::Created->value, $data['status']);
            }
        }
        public function testGamesListFilteredByInvalidStatusReturnsBadRequest():void
        {
            $this->client->request('GET','/api/games?status=InvalidStatus');
            $this->assertResponseStatusCodeSame(400);
        }

        // createdAt
        public function testGamesListFilteredByCreatedAtDayReturnsFilteredResults():void
        {
            $this->client->request('GET','/api/games?createdAt=2026-01-15');
            $responseData = json_decode($this->client->getResponse()->getContent(), true);

            $this->assertResponseIsSuccessful();
            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);
            $this->assertCount(2, $responseData);
            foreach($responseData as $data){
                $this->assertStringStartsWith("2026-01-15", $data['createdAt']);
            }
        }
        public function testGamesListFilteredByCreatedAtDateHourReturnsBadRequest():void
        {
            $this->client->request('GET','/api/games?createdAt=2026-01-15 20');
            $this->assertResponseStatusCodeSame(400);
        }
        public function testGamesListFilteredByCreatedAtTimeReturnsBadRequest():void
        {
            $this->client->request('GET','/api/games?createdAt=14:30');
            $this->assertResponseStatusCodeSame(400);
        }
        public function testGamesListFilteredByInvalidCreatedDateReturnsBadRequest():void
        {
            $this->client->request('GET','/api/games?createdAt=0000-00-00');
            $this->assertResponseStatusCodeSame(400);
        }

        // startedAt
        public function testGamesListFilteredByStartedAtDayReturnsFilteredResults():void
        {
            $this->client->request('GET','/api/games?startedAt=2026-01-15');
            $responseData = json_decode($this->client->getResponse()->getContent(), true);

            $this->assertResponseIsSuccessful();
            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);
            $this->assertCount(2, $responseData);
            foreach($responseData as $data){
                $this->assertStringStartsWith("2026-01-15", $data['startedAt']);
            }
        }
        public function testGamesListFilteredByStartedAtDateHourReturnsBadRequest():void
        {
            $this->client->request('GET','/api/games?startedAt=2026-01-15 20:05');
            $this->assertResponseStatusCodeSame(400);
        }
        public function testGamesListFilteredByStartedAtTimeReturnsBadRequest():void
        {
            $this->client->request('GET','/api/games?startedAt=20:05');
            $this->assertResponseStatusCodeSame(400);
        }
        public function testGamesListFilteredByInvalidStartedDateReturnsBadRequest():void
        {
            $this->client->request('GET','/api/games?startedAt=0000-00-00');
            $this->assertResponseStatusCodeSame(400);
        }

        // endedAt
        public function testGamesListFilteredByEndedAtDayReturnsFilteredResults():void
        {
            $this->client->request('GET','/api/games?endedAt=2027-01-01');
            $responseData = json_decode($this->client->getResponse()->getContent(), true);

            $this->assertResponseIsSuccessful();
            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);
            $this->assertCount(1, $responseData);
            foreach($responseData as $data){
                $this->assertStringStartsWith("2027-01-01", $data['endedAt']);
            }
        }
        public function testGamesListFilteredByEndedAtDateHourReturnsBadRequest():void
        {
            $this->client->request('GET','/api/games?endedAt=2026-01-16 00:25');
            $this->assertResponseStatusCodeSame(400);
        }
        public function testGamesListFilteredByEndedAtTimeReturnsBadRequest():void
        {
            $this->client->request('GET','/api/games?endedAt=00:15');
            $this->assertResponseStatusCodeSame(400);
        }
        public function testGamesListFilteredByInvalidEndedDateReturnsBadRequest():void
        {
            $this->client->request('GET','/api/games?endedAt=0000-00-00');
            $this->assertResponseStatusCodeSame(400);
        }

        // rounds
        public function testGamesListFilteredByroundsReturnsFilteredResults():void
        {
            $this->client->request('GET','/api/games?rounds=0');
            $responseData = json_decode($this->client->getResponse()->getContent(), true);

            $this->assertResponseIsSuccessful();
            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);
            foreach($responseData as $data){
                $this->assertSame(0, $data['rounds']);
            }
        }

        public function testGamesListFilteredByNegativeRoundsReturnsBadRequest():void
        {
            $this->client->request('GET','/api/games?rounds=-1');
            $this->assertResponseStatusCodeSame(400);
        }

        // finished
        public function testGamesListFilteredByIsFinishedTrueReturnsFilteredResults():void
        {
            $this->client->request('GET','/api/games?isFinished=true');
            $responseData = json_decode($this->client->getResponse()->getContent(), true);

            $this->assertResponseIsSuccessful();
            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);
            foreach($responseData as $data){
                $this->assertSame(GameStatus::Ended->value, $data['status']);
            }
        }
        public function testGamesListFilteredByIsFinishedFalseReturnsFilteredResults():void
        {
            $this->client->request('GET','/api/games?isFinished=false');
            $responseData = json_decode($this->client->getResponse()->getContent(), true);

            $this->assertResponseIsSuccessful();
            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);
            foreach($responseData as $data){
                $this->assertNotSame(GameStatus::Ended->value, $data['status']);
            }
        }
        public function testGamesListFilteredByIsFinishedInvalidReturnsBadRequest():void
        {
            $this->client->request('GET', '/api/games?isFinished=InvalidValue');
            $this->assertResponseStatusCodeSame(400);
        }
        
        public function testGamesListFilteredByMultipleFiltersReturnsFilteredResults():void
        {
            $this->client->request('GET', '/api/games?status=created&rounds=0');
            $responseData = json_decode($this->client->getResponse()->getContent(), true);

            $this->assertResponseIsSuccessful();
            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);
            $this->assertCount(2, $responseData);
            foreach($responseData as $data){
                $this->assertSame(GameStatus::Created->value, $data['status']);
                $this->assertSame(0, $data['rounds']);
            }
        }

        public function testGamesListFilteredByUnknownParameterIgnoreParameterAndReturnsSuccess():void
        {
            $this->client->request('GET', '/api/games?invalidParameter=value');
            $responseData = json_decode($this->client->getResponse()->getContent(), true);

            $this->assertResponseIsSuccessful();
            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);
            $this->assertCount(count(GameFixtures::LIST), $responseData);
        }

        public function testGamesListFilteredByParameterAndUnknownParameterIgnoreUnknownParameterReturnsFilteredResult():void
        {
            $this->client->request('GET', '/api/games?status=created&invalidParameter=value');
            $responseData = json_decode($this->client->getResponse()->getContent(), true);

            $this->assertResponseIsSuccessful();
            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);
            $this->assertCount(2, $responseData);
            foreach($responseData as $data){
                $this->assertSame(GameStatus::Created->value, $data['status']);
            }
        }

        // Relations
        public function testGameListRetrieveParticipationsWithExpectedFields():void
        {
            $this->client->request('GET', '/api/games');
            $responseData = json_decode($this->client->getResponse()->getContent(), true);

            $this->assertResponseIsSuccessful();
            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);
            
            $gamesWithParticipations = 0;
            $collectedCards = 0;
            $expectedParticipationFields = ['id','isBot','playOrder','hasWon','eliminatedRound','cardsAcquired','hypothesesCount','cardsShown','cardsViewed','distanceWalked','destinationsReached','user','userCharacter','collects'];
            $expectedUserFields = ['id','username','language'];
            $expectedCharacterFields = ['id','name','favoriteItemType'];
            $expectedCollectsFields = ['id','card','acquisitionRound'];
            $expectedCardFields = ['id','name','type'];
            foreach($responseData as $data){
                if ($data['participations']!==null){
                    $gamesWithParticipations++;
                    foreach($data['participations'] as $participation){
                        $this->assertEqualsCanonicalizing($expectedParticipationFields, array_keys($participation));
                        $this->assertEqualsCanonicalizing($expectedUserFields, array_keys($participation['user']));
                        $this->assertEqualsCanonicalizing($expectedCharacterFields, array_keys($participation['userCharacter']));

                        $this->assertIsArray($participation['collects']);
                        if (!empty($participation['collects'])){
                            foreach($participation['collects'] as $cardCollection){
                                $this->assertEqualsCanonicalizing($expectedCollectsFields, array_keys($cardCollection));
                                $this->assertEqualsCanonicalizing($expectedCardFields, array_keys($cardCollection['card']));
                                $collectedCards++;
                            }
                        }
                        
                    }
                }
            }
            $this->assertGreaterThan(0, $gamesWithParticipations, 'No game found with participation !');
            $this->assertGreaterThan(0, $collectedCards, 'No one has collected any cards in test !');
        }

    // =========================================
    // Test /api/games/{id} endpoint
    // =========================================
    
    public function testGamesShowReturnsFilteredResult():void
    {
        $repository = static::getContainer()->get(GameRepository::class);
        $games = $repository->findAll();
        $this->assertNotEmpty($games);
        $game = $games[0];

        $this->client->request('GET', '/api/games/'.$game->getId());
        
        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('Content-Type', 'application/json');

        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertSame($game->getId(), $responseData['id']);
        $this->assertSame($game->getStatus()->value, $responseData['status']);
        $this->assertSame($game->getPlayersCount(), $responseData['playersCount']);
        $this->assertSame($game->getCreatedAt()?->format('c'), $responseData['createdAt']);
        $this->assertSame($game->getStartedAt()?->format('c'), $responseData['startedAt']);
        $this->assertSame($game->getEndedAt()?->format('c'), $responseData['endedAt']);
        $this->assertSame($game->getRounds(), $responseData['rounds']);
    }

    public function testGamesShowReturnsNotFoundOnNonExistantId():void{
        $this->client->request('GET','/api/games/999999999');
        $this->assertResponseStatusCodeSame(404);
    }

    public function testGameShowReturnsNotFoundOnNonNumericalId():void
    {
        $this->client->request('GET','/api/games/abc');
        $this->assertResponseStatusCodeSame(404);
    }

    public function testGameShowReturnsNotFoundOnNegativeId():void
    {
        $this->client->request('GET','/api/games/-1');
        $this->assertResponseStatusCodeSame(404);
    }

    public function testGameShowRedirectsOnEmptyId():void
    {
        $this->client->request('GET','/api/games/');
        $this->assertResponseStatusCodeSame(301);
    }

    public function testGameShowRetrieveParticipationsWithExpectedFields():void
    {
        $repository = static::getContainer()->get(GameRepository::class);
        $games = $repository->findAll();
        $this->assertNotEmpty($games);
        // Acquiring a game with participations
        $game = null;
        foreach($games as $onegame){
            if (!empty($onegame->getParticipations())){
                $game = $onegame;
                break;
            }
        }
        $this->assertNotNull($game);

        $this->client->request('GET', '/api/games/'.$game->getId());
        
        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('Content-Type', 'application/json');

        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        // User : id, username, language
        // Participation
        $this->assertNotNull($responseData['participations']);
        // Asserting available User fields

        $collectedCards = 0;
        $expectedParticipationFields = ['id','isBot','playOrder','hasWon','eliminatedRound','cardsAcquired','hypothesesCount','cardsShown','cardsViewed','distanceWalked','destinationsReached','user','userCharacter','collects'];
        $expectedUserFields = ['id','username','language'];
        $expectedCharacterFields = ['id','name','favoriteItemType'];
        $expectedCollectsFields = ['id','card','acquisitionRound'];
        $expectedCardFields = ['id','name','type'];
        foreach($responseData['participations'] as $participation){
            $this->assertEqualsCanonicalizing($expectedParticipationFields, array_keys($participation));
            $this->assertEqualsCanonicalizing($expectedUserFields, array_keys($participation['user']));
            $this->assertEqualsCanonicalizing($expectedCharacterFields, array_keys($participation['userCharacter']));
            
            $this->assertIsArray($participation['collects']);
            if (!empty($participation['collects'])){
                foreach($participation['collects'] as $cardCollection){
                    $this->assertEqualsCanonicalizing($expectedCollectsFields, array_keys($cardCollection));
                    $this->assertEqualsCanonicalizing($expectedCardFields, array_keys($cardCollection['card']));
                    $collectedCards++;
                }
            }
        }
    }

}