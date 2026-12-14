<?php
namespace App\Tests\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use App\DataFixtures\CharacterPowerFixtures;
use App\DataFixtures\CharacterFixtures;
use App\Entity\CharacterPower;
use App\Repository\CharacterPowerRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use PHPUnit\Framework\Attributes\DataProvider;

class CharacterPowersControllerTest extends WebTestCase
{
    //===========================================
    //Test /api/characterpowers endpoint
    //===========================================

    private KernelBrowser $client;
    public function setUp():void
    {
        $this->client = static::createClient();
    }

    public function testCharacterPowersListReturnsSuccess(): void
    {
        $this->client->request('GET', '/api/characterpowers');
        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('Content-Type','application/json');
    }

    public function testCharacterPowersListReturnsAllResultsWithExpectedShapes(): void
    {
        $this->client->request('GET', '/api/characterpowers');
        $responseData = json_decode($this->client->getResponse()->getContent(),true);

        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(count(CharacterPowerFixtures::LIST), $responseData);
        $expectedColumns = ['id','code','name','description','characters'];
        foreach($responseData as $data){
            $this->assertEqualsCanonicalizing($expectedColumns, array_keys($data));
            $this->assertIsInt($data["id"]);
            $this->assertIsString($data["code"]);
            $this->assertIsString($data["name"]);
            $this->assertIsString($data["description"]);
            $this->assertIsArray($data["characters"]);
            // Only characters ID
            foreach($data["characters"] as $character){
                $this->assertEqualsCanonicalizing(['id'], array_keys($character));
            }
        }
    }
    public static function characterPowerParametersNameProvider():array
    {
        return [['id'],['code'],['name'],['description'],['characters']];
    }
    #[DataProvider('characterPowerParametersNameProvider')]
    public function testCharacterPowersListNullParamsReturnsBadRequest(string $parameterName):void
    {
        $this->client->request('GET','/api/characterpowers?'.$parameterName."=");
        $this->assertResponseStatusCodeSame(400, "Parameter ".$parameterName." null must return 400 Bad Request, ".$this->client->getResponse()->getStatusCode()." returned");
    }

    // Filter code
    public function testCharacterPowersListFilteredByCodeReturnsSingleFilteredResult(): void
    {
        $this->client->request('GET', '/api/characterpowers?code=jinkies');
        $responseData = json_decode($this->client->getResponse()->getContent(),true);

        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(1, $responseData);
        foreach($responseData as $data){
            $this->assertSame('jinkies', $data['code']);
        }
    }

    public function testCharacterPowersListFilteredByCodeUnderscoreReturnsSingleFilteredResult(): void
    {
        $this->client->request('GET', '/api/characterpowers?code=ca_alors');
        $responseData = json_decode($this->client->getResponse()->getContent(),true);

        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(1, $responseData);
        foreach($responseData as $data){
            $this->assertSame('ca_alors', $data['code']);
        }
    }

    public function testCharacterPowersListFilteredByPartialCodeReturnsEmptyArray(): void
    {
        $this->client->request('GET', '/api/characterpowers?code=jink');
        $responseData = json_decode($this->client->getResponse()->getContent(),true);
        $this->assertIsArray($responseData);
        $this->assertEmpty($responseData);
    }

    public function testCharacterPowersListFilteredByInvalidCodeReturnsEmptyArray(): void
    {
        $this->client->request('GET', '/api/characterpowers?code=invalidValue');
        $responseData = json_decode($this->client->getResponse()->getContent(),true);
        $this->assertIsArray($responseData);
        $this->assertEmpty($responseData);
    }

    // Filter name

    public function testCharacterPowersListFilteredByNameReturnsFilteredResults():void
    {
        $this->client->request('GET', '/api/characterpowers?name=Jinkies');
        $responseData = json_decode($this->client->getResponse()->getContent(),true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(2,$responseData);
        foreach($responseData as $data){
            $this->assertStringContainsString('jinkies', strtolower($data["name"]));
        }
    }

    public function testCharacterPowersListFilterNameIgnoresLetterCase():void
    {
        $this->client->request('GET', '/api/characterpowers?name=jinkies');
        $responseData = json_decode($this->client->getResponse()->getContent(),true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(2,$responseData);
        foreach($responseData as $data){
            $this->assertStringContainsString('jinkies', strtolower($data["name"]));
        }
    }

    public function testCharacterPowersListReturnsEmptyArrayOnInvalidName():void
    {
        $this->client->request('GET', '/api/characterpowers?name=invalidName');
        $responseData = json_decode($this->client->getResponse()->getContent(),true);
        $this->assertIsArray($responseData);
        $this->assertEmpty($responseData);
    }

    public function testCharacterPowersListFilterNameAcceptsSpecialCharacters():void
    {
        $this->client->request('GET', '/api/characterpowers?name=jinkies%');
        $responseData = json_decode($this->client->getResponse()->getContent(),true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(2,$responseData);
        foreach($responseData as $data){
            $this->assertStringContainsString('jinkies%', strtolower($data["name"]));
        }
    }

    public function testCharacterPowersListFilterNameAcceptsUnderscore():void
    {
        $this->client->request('GET', '/api/characterpowers?name=flair_de');
        $responseData = json_decode($this->client->getResponse()->getContent(),true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(1,$responseData);
        foreach($responseData as $data){
            $this->assertStringContainsString('flair_de', strtolower($data["name"]));
        }
    }

    public function testCharacterPowersListFilterNameAcceptsQuote():void
    {
        $this->client->request('GET', '/api/characterpowers?name=t\'es où');
        $responseData = json_decode($this->client->getResponse()->getContent(),true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(1,$responseData);
        foreach($responseData as $data){
            $this->assertStringContainsString('t\'es où', strtolower($data["name"]));
        }
    }

    public function testCharacterPowersListReturnsEmptyArrayOnSQLInjection():void
    {
        $this->client->request('GET','/api/characterpowers', ['name' => "' OR 1=1 --"]);
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseIsSuccessful();
        $this->assertIsArray($responseData);
        $this->assertEmpty($responseData);
    }

    //===========================================
    //Test /api/characterpowers/{id} endpoint
    //===========================================

    public function testCharacterPowerShowReturnsFilteredResult():void
    {
        $repository = static::getContainer()->get(CharacterPowerRepository::class);
        $characterPowers = $repository->findAll();
        $this->assertNotEmpty($characterPowers);
        $characterPower = $characterPowers[0];
        $id = $characterPower->getId();

        $this->client->request('GET','/api/characterpowers/'.$id);
        $responseData = json_decode($this->client->getResponse()->getContent(),true);

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('Content-Type','application/json');

        $this->assertSame($characterPower->getId(), $responseData['id']);
        $this->assertSame($characterPower->getCode(), $responseData['code']);
        $this->assertSame($characterPower->getName(), $responseData['name']);
        $this->assertSame($characterPower->getDescription(), $responseData['description']);
        $this->assertCount(count($characterPower->getCharacterIds()), $responseData['characters']);
        foreach($responseData['characters'] as $character){
            $this->assertEqualsCanonicalizing(['id'], array_keys($character));
        }
    }

    public function testCharacterPowerShowReturnsNotFoundOnNonExistantId():void
    {
        $this->client->request('GET','/api/characterpowers/9999999');
        $this->assertResponseStatusCodeSame(404);
    }
    public function testCharacterPowerShowReturnsNotFoundOnNonNumericalId():void
    {
        $this->client->request('GET','/api/characterpowers/abc');
        $this->assertResponseStatusCodeSame(404);
    }
    public function testCharacterPowerShowReturnsNotFoundOnNegativeId():void
    {
        $this->client->request('GET','/api/characterpowers/-1');
        $this->assertResponseStatusCodeSame(404);
    }
    public function testCharacterPowerShowRedirectsOnEmptyId():void
    {
        $this->client->request('GET','/api/characterpowers/');
        $this->assertResponseStatusCodeSame(301);
    }

}