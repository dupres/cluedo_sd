<?php

namespace App\tests\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use App\DataFixtures\ParticipationFixtures;
use App\Entity\Participation;
use App\Repository\ParticipationRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use PHPUnit\Framework\Attributes\DataProvider;

class ParticipationsControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    public function setUp(): void
    {
        $this->client = static::createClient();
    }

    // =========================================
    // Test /api/participation endpoint
    // =========================================

    public function testParticipationsListReturnsSuccess(): void
    {
        $this->client->request('GET', '/api/participations');
        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('Content-Type', 'application/json');
    }

    public function testParticipationsListReturnsAllParticipationsWIthExpectedShapes():void
    {
        $this->client->request('GET','/api/participations');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(count(ParticipationFixtures::LIST), $responseData);

        $expectedColumns = ['id','isBot','playOrder','hasWon','eliminatedRound','cardsAcquired','hypothesesCount','cardsShown','cardsViewed','distanceWalked','destinationsReached'];
        foreach($responseData as $data){
            $this->assertEqualsCanonicalizing($expectedColumns, array_keys($data));
            
            $this->assertIsInt($data['id']);
            $this->assertIsBool($data['isBot']);
            $this->assertIsInt($data['playOrder']);
            $this->assertIsBool($data['hasWon']);
            
            if ($data['eliminatedRound'])
                $this->assertIsInt($data['eliminatedRound']);
            if ($data['cardsAcquired'])
                $this->assertIsInt($data['cardsAcquired']);
            if ($data['hypothesesCount'])
                $this->assertIsInt($data['hypothesesCount']);
            if ($data['cardsShown'])
                $this->assertIsInt($data['cardsShown']);
            if ($data['cardsViewed'])
                $this->assertIsInt($data['cardsViewed']);
            if ($data['distanceWalked'])
                $this->assertIsInt($data['distanceWalked']);
            if ($data['destinationsReached'])
                $this->assertIsInt($data['destinationsReached']);
        }
    }

    public static function participationParametersNameProvider():array
    {
        return [['id'],['isBot'],['playOrder'],['hasWon'],['eliminatedRound'],['cardsAcquired'],['hypothesesCount'],['cardsShown'],['cardsViewed'],['distanceWalked'],['destinationsReached']];
    }
    #[DataProvider('participationParametersNameProvider')]
    public function testParticipationsListFilteredByNullFilterReturnsBadRequest(string $participationParameterName):void
    {
        $this->client->request('GET','/api/participations?'.$participationParameterName.'=');
        $this->assertResponseStatusCodeSame(400,'Parameter '.$participationParameterName.' null must return 400 Bad Request, '.$this->client->getResponse()->getStatusCode().' returned');
    }

    // ==== Bool filters ====

    // ================= isBot
    public function testParticipationsListFilteredByIsBotTrueReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?isBot=true');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(8, $responseData);
        foreach($responseData as $data){
            $this->assertTrue($data['isBot']);
        }
    }
    public function testParticipationsListFilteredByIsBotFalseReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?isBot=false');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(10, $responseData);
        foreach($responseData as $data){
            $this->assertFalse($data['isBot']);
        }
    }
    public function testParticipationsListFilteredByIsBot1ReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?isBot=1');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(8, $responseData);
        foreach($responseData as $data){
            $this->assertTrue($data['isBot']);
        }
    }
    public function testParticipationsListFilteredByIsBot0ReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?isBot=0');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(10, $responseData);
        foreach($responseData as $data){
            $this->assertFalse($data['isBot']);
        }
    }
    public function testParticipationsListFilteredByIsBotInvalidValueReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?isBot=InvalidParameter');
        $this->assertResponseStatusCodeSame(400);
    }

    
    // ================= hasWon
    public function testParticipationsListFilteredByHasWonTrueReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?hasWon=true');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(2, $responseData);
        foreach($responseData as $data){
            $this->assertTrue($data['hasWon']);
        }
    }
    public function testParticipationsListFilteredByHasWonFalseReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?hasWon=false');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(16, $responseData);
        foreach($responseData as $data){
            $this->assertFalse($data['hasWon']);
        }
    }
    public function testParticipationsListFilteredByHasWon1ReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?hasWon=1');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(2, $responseData);
        foreach($responseData as $data){
            $this->assertTrue($data['hasWon']);
        }
    }
    public function testParticipationsListFilteredByHasWon0ReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?hasWon=0');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(16, $responseData);
        foreach($responseData as $data){
            $this->assertFalse($data['hasWon']);
        }
    }
    public function testParticipationsListFilteredByHasWonInvalidParameterReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?hasWon=InvalidParameter');
        $this->assertResponseStatusCodeSame(400);
    }

    // ==== Int filters ====

    // ================= playOrder
    public function testParticipationsListFilteredByPlayOrderValidReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?playOrder=2');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(5, $responseData);
        foreach($responseData as $data){
            $this->assertSame(2, $data['playOrder']);
        }
    }
    public function testParticipationsListFilteredByPlayOrderZeroReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?playOrder=0');
        $this->assertResponseStatusCodeSame(400);
    }
    public function testParticipationsListFilteredByPlayOrderNegativeReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?playOrder=-1');
        $this->assertResponseStatusCodeSame(400);
    }
    public function testParticipationsListFilteredByPlayOrderFloatReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?playOrder=1.2');
        $this->assertResponseStatusCodeSame(400);
    }
    public function testParticipationsListFilteredByPlayOrderNonNumericReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?playOrder=InvalidValue');
        $this->assertResponseStatusCodeSame(400);
    }

    // eliminatedRound
    public function testParticipationsListFilteredByEliminatedRoundValidReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?eliminatedRound=5');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(2, $responseData);
        foreach($responseData as $data){
            $this->assertSame(5, $data['eliminatedRound']);
        }
    }
    public function testParticipationsListFilteredByEliminatedRoundZeroReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?eliminatedRound=0');
        $this->assertResponseStatusCodeSame(400);
    }
    public function testParticipationsListFilteredByEliminatedRoundNegativeReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?eliminatedRound=-1');
        $this->assertResponseStatusCodeSame(400);
    }
    public function testParticipationsListFilteredByEliminatedRoundFloatReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?eliminatedRound=1.2');
        $this->assertResponseStatusCodeSame(400);
    }
    public function testParticipationsListFilteredByEliminatedRoundNonNumericReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?eliminatedRound=InvalidValue');
        $this->assertResponseStatusCodeSame(400);
    }

    // cardsAcquired
    public function testParticipationsListFilteredByCardsAcquiredValidReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?cardsAcquired=2');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(2, $responseData);
        foreach($responseData as $data){
            $this->assertSame(2, $data['cardsAcquired']);
        }
    }
    public function testParticipationsListFilteredByCardsAcquiredZeroReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?cardsAcquired=0');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(7, $responseData);
        foreach($responseData as $data){
            $this->assertSame(0, $data['cardsAcquired']);
        }
    }
    public function testParticipationsListFilteredByCardsAcquiredNegativeReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?cardsAcquired=-1');
        $this->assertResponseStatusCodeSame(400);
    }
    public function testParticipationsListFilteredByCardsAcquiredFloatReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?cardsAcquired=1.2');
        $this->assertResponseStatusCodeSame(400);
    }
    public function testParticipationsListFilteredByCardsAcquiredNonNumericReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?cardsAcquired=InvalidValue');
        $this->assertResponseStatusCodeSame(400);
    }

    // hypothesesCount
    public function testParticipationsListFilteredByHypothesesCountValidReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?hypothesesCount=2');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(3, $responseData);
        foreach($responseData as $data){
            $this->assertSame(2, $data['hypothesesCount']);
        }
    }
    public function testParticipationsListFilteredByHypothesesCountZeroReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?hypothesesCount=0');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(7, $responseData);
        foreach($responseData as $data){
            $this->assertSame(0, $data['hypothesesCount']);
        }
    }
    public function testParticipationsListFilteredByHypothesesCountNegativeReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?hypothesesCount=-1');
        $this->assertResponseStatusCodeSame(400);
    }
    public function testParticipationsListFilteredByHypothesesCountFloatReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?hypothesesCount=1.2');
        $this->assertResponseStatusCodeSame(400);
    }
    public function testParticipationsListFilteredByHypothesesCountNonNumericReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?hypothesesCount=InvalidValue');
        $this->assertResponseStatusCodeSame(400);
    }

    // cardsShown  
    public function testParticipationsListFilteredByCardsShownValidReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?cardsShown=2');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(2, $responseData);
        foreach($responseData as $data){
            $this->assertSame(2, $data['cardsShown']);
        }
    }
    public function testParticipationsListFilteredByCardsShownZeroReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?cardsShown=0');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(8, $responseData);
        foreach($responseData as $data){
            $this->assertSame(0, $data['cardsShown']);
        }
    }
    public function testParticipationsListFilteredByCardsShownNegativeReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?cardsShown=-1');
        $this->assertResponseStatusCodeSame(400);
    }
    public function testParticipationsListFilteredByCardsShownFloatReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?cardsShown=1.2');
        $this->assertResponseStatusCodeSame(400);
    }
    public function testParticipationsListFilteredByCardsShownNonNumericReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?cardsShown=InvalidValue');
        $this->assertResponseStatusCodeSame(400);
    }

    // cardsViewed
    public function testParticipationsListFilteredByCardsViewedValidReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?cardsViewed=2');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(2, $responseData);
        foreach($responseData as $data){
            $this->assertSame(2, $data['cardsViewed']);
        }
    }
    public function testParticipationsListFilteredByCardsViewedZeroReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?cardsViewed=0');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(8, $responseData);
        foreach($responseData as $data){
            $this->assertSame(0, $data['cardsViewed']);
        }
    }
    public function testParticipationsListFilteredByCardsViewedNegativeReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?cardsViewed=-1');
        $this->assertResponseStatusCodeSame(400);
    }
    public function testParticipationsListFilteredByCardsViewedFloatReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?cardsViewed=1.2');
        $this->assertResponseStatusCodeSame(400);
    }
    public function testParticipationsListFilteredByCardsViewedNonNumericReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?cardsViewed=InvalidValue');
        $this->assertResponseStatusCodeSame(400);
    }

    // distanceWalked
    public function testParticipationsListFilteredByDistanceWalkedValidReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?distanceWalked=14');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(2, $responseData);
        foreach($responseData as $data){
            $this->assertSame(14, $data['distanceWalked']);
        }
    }
    public function testParticipationsListFilteredByDistanceWalkedZeroReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?distanceWalked=0');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(6, $responseData);
        foreach($responseData as $data){
            $this->assertSame(0, $data['distanceWalked']);
        }
    }
    public function testParticipationsListFilteredByDistanceWalkedNegativeReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?distanceWalked=-1');
        $this->assertResponseStatusCodeSame(400);
    }
    public function testParticipationsListFilteredByDistanceWalkedFloatReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?distanceWalked=1.2');
        $this->assertResponseStatusCodeSame(400);
    }
    public function testParticipationsListFilteredByDistanceWalkedNonNumericReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?distanceWalked=InvalidValue');
        $this->assertResponseStatusCodeSame(400);
    }

    // destinationsReached
    public function testParticipationsListFilteredByDestinationsReachedValidReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?destinationsReached=2');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(2, $responseData);
        foreach($responseData as $data){
            $this->assertSame(2, $data['destinationsReached']);
        }
    }
    public function testParticipationsListFilteredByDestinationsReacheZeroReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/participations?destinationsReached=0');
        $this->assertResponseIsSuccessful();
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(8, $responseData);
        foreach($responseData as $data){
            $this->assertSame(0, $data['destinationsReached']);
        }
    }
    public function testParticipationsListFilteredByDestinationsReachedNegativeReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?destinationsReached=-1');
        $this->assertResponseStatusCodeSame(400);
    }
    public function testParticipationsListFilteredByDestinationsReachedFloatReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?destinationsReached=1.2');
        $this->assertResponseStatusCodeSame(400);
    }
    public function testParticipationsListFilteredByDestinationsReachedNonNumericReturnsBadRequest():void
    {
        $this->client->request('GET','/api/participations?destinationsReached=InvalidValue');
        $this->assertResponseStatusCodeSame(400);
    }


    // =========================================
    // Test /api/participation/{id} endpoint
    // =========================================

    public function testParticipationsShowReturnsFilteredResult():void
    {
        $repository = static::getContainer()->get(ParticipationRepository::class);
        $participations = $repository->findAll();
        $this->assertNotEmpty($participations);
        $participation = $participations[0];

        $this->client->request('GET', '/api/participations/'.$participation->getId());
        
        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('Content-Type', 'application/json');

        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertSame($participation->getId(), $responseData['id']);
        $this->assertSame($participation->isBot(), $responseData['isBot']);
        $this->assertSame($participation->getPlayOrder(), $responseData['playOrder']);
        $this->assertSame($participation->hasWon(), $responseData['hasWon']);
        $this->assertSame($participation->getEliminatedRound(), $responseData['eliminatedRound']);
        $this->assertSame($participation->getCardsAcquired(), $responseData['cardsAcquired']);
        $this->assertSame($participation->getHypothesesCount(), $responseData['hypothesesCount']);
        $this->assertSame($participation->getCardsShown(), $responseData['cardsShown']);
        $this->assertSame($participation->getCardsViewed(), $responseData['cardsViewed']);
        $this->assertSame($participation->getDistanceWalked(), $responseData['distanceWalked']);
        $this->assertSame($participation->getDestinationsReached(), $responseData['destinationsReached']);
    }

    public function testParticipationsShowReturnsNotFoundOnNonExistantId():void{
        $this->client->request('GET','/api/participations/999999999');
        $this->assertResponseStatusCodeSame(404);
    }

    public function testParticipationShowReturnsNotFoundOnNonNumericalId():void
    {
        $this->client->request('GET','/api/participations/abc');
        $this->assertResponseStatusCodeSame(404);
    }

    public function testParticipationShowReturnsNotFoundOnNegativeId():void
    {
        $this->client->request('GET','/api/participations/-1');
        $this->assertResponseStatusCodeSame(404);
    }

    public function testParticipationShowRedirectsOnEmptyId():void
    {
        $this->client->request('GET','/api/participations/');
        $this->assertResponseStatusCodeSame(301);
    }
}