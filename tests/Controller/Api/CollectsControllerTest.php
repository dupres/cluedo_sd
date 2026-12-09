<?php

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use App\DataFixtures\CollectsFixtures;
use App\Entity\Collects;
use App\Repository\CollectsRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use PHPUnit\Framework\Attributes\DataProvider;

class CollectsControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    public function setUp(): void
    {
        $this->client = static::createClient();
    }

    // =========================================
    // Test /api/collects endpoint
    // =========================================

    public function testCollectsListReturnsSuccess():void
    {
        $this->client->request('GET','/api/collects');
        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('Content-Type', 'application/json');
    }

    public function testCollectsListReturnsAllParticipationsWIthExpectedShapes():void
    {
        $this->client->request('GET','/api/collects');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(count(CollectsFixtures::LIST), $responseData);

        $expectedColumns = ['id','acquisitionRound'];
        foreach($responseData as $data){
            $this->assertEqualsCanonicalizing($expectedColumns, array_keys($data));

            $this->assertIsInt($data['id']);
            $this->assertIsInt($data['acquisitionRound']);
        }
    }

    // AcquisitionRound
    public function testCollectsListFilteredByAcquisitionReturnsFilteredResults(){
        $this->client->request('GET','/api/collects?acquisitionRound=5');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseIsSuccessful();
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(2, $responseData);
        foreach($responseData as $data){
            $this->assertSame(5, $data['acquisitionRound']);
        }
    }
    public function testCollectsListFilteredByAcquisitionZeroReturnsFilteredResults(){
        $this->client->request('GET','/api/collects?acquisitionRound=0');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseIsSuccessful();
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(2, $responseData);
        foreach($responseData as $data){
            $this->assertSame(0, $data['acquisitionRound']);
        }
    }
    public function testCollectsListFilteredByAcquisitionNullReturnsBadRequest(){
        $this->client->request('GET','/api/collects?acquisitionRound=');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertResponseStatusCodeSame(400);
    }
    public function testCollectsListFilteredByAcquisitionNegativeReturnsBadRequest(){
        $this->client->request('GET','/api/collects?acquisitionRound=-1');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertResponseStatusCodeSame(400);
    }
    public function testCollectsListFilteredByAcquisitionFloatReturnsBadRequest(){
        $this->client->request('GET','/api/collects?acquisitionRound=1.2');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertResponseStatusCodeSame(400);
    }
    public function testCollectsListFilteredByAcquisitionNotNumericReturnsBadRequest(){
        $this->client->request('GET','/api/collects?acquisitionRound=abc');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertResponseStatusCodeSame(400);
    }

    // =========================================
    // Test /api/collects/{id} endpoint
    // =========================================
    public function testCollectsShowReturnsFilteredResult(){
        $repository = static::getContainer()->get(CollectsRepository::class);
        $collections = $repository->findAll();
        $this->assertNotEmpty($collections);
        $collection = $collections[0];

        $this->client->request('GET','/api/collects/'.$collection->getId());

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('Content-Type', 'application/json');

        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertSame($collection->getId(), $responseData['id']);
        $this->assertSame($collection->getAcquisitionRound(), $responseData['acquisitionRound']);
    }
    public function testCollectsShowReturnsNotFoundOnNonExistantId():void{
        $this->client->request('GET','/api/collects/999999999');
        $this->assertResponseStatusCodeSame(404);
    }

    public function testParticipationShowReturnsNotFoundOnNonNumericalId():void
    {
        $this->client->request('GET','/api/collects/abc');
        $this->assertResponseStatusCodeSame(404);
    }

    public function testParticipationShowReturnsNotFoundOnNegativeId():void
    {
        $this->client->request('GET','/api/collects/-1');
        $this->assertResponseStatusCodeSame(404);
    }

    public function testParticipationShowRedirectsOnEmptyId():void
    {
        $this->client->request('GET','/api/collects/');
        $this->assertResponseStatusCodeSame(301);
    }

}