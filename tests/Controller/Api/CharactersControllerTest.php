<?php
namespace App\Tests\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use App\DataFixtures\CharacterFixtures;
use App\Entity\Character;
use App\Repository\CharacterRepository;
use App\Enum\ItemType;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

class CharactersControllerTest extends WebTestCase
{
    //===========================================
    //Test /api/characters endpoint
    //===========================================

    private KernelBrowser $client;
    public function setUp():void
    {
        $this->client = static::createClient();
    }

    public function testCharactersListReturnsSuccess(): void
    {
        $this->client->request('GET', '/api/characters');
        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('Content-Type','application/json');
    }

    public function testCharactersListReturnsAllCharactersWithExpectedShape(): void
    {
        $this->client->request('GET','/api/characters');
        $responseData = json_decode($this->client->getResponse()->getContent(),true);

        $this->assertIsArray($responseData);
        $this->assertCount(count(CharacterFixtures::CHARACTER_DATA), $responseData);
        
        $allowedItemTypes = [null];
        foreach(ItemType::cases() as $case){
            $allowedItemTypes[] = $case->value;
        }
        foreach($responseData as $data){
            $this->assertEqualsCanonicalizing(['id','name','favoriteItemType'], array_keys($data));
            $this->assertContains($data['favoriteItemType'], $allowedItemTypes);
        }
    }

    public function testCharactersListReturnsFilteredResults(): void
    {
        $this->client->request('GET','/api/characters?name=doo');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertIsArray($responseData);
        $this->assertEqualsCanonicalizing(['Scooby Doo', 'Scrappy Doo'], array_column($responseData, 'name'));
    }

    public function testCharactersListFilterNameIgnoreLetterCase(): void
    {
        $this->client->request('GET','/api/characters?name=DOO');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertIsArray($responseData);
        $this->assertEqualsCanonicalizing(['Scooby Doo', 'Scrappy Doo'], array_column($responseData, 'name'));
    }


    public function testCharactersListReturnsAllCharactersOnEmptyName(): void
    {
        $this->client->request('GET','/api/characters?name=');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertSame(count($responseData), count(CharacterFixtures::CHARACTER_DATA));
    }

    public function testCharactersListReturnsEmptyArrayOnInvalidName():void
    {
        $this->client->request('GET','/api/characters?name=InvalidName');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertResponseIsSuccessful();
        $this->assertIsArray($responseData);
        $this->assertEmpty($responseData);
    }

    public function testCharactersListFilterNameAcceptsSpecialCharacters():void
    {
        $this->client->request('GET','/api/characters?name=Da%phné \'Blake');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseIsSuccessful();
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        foreach($responseData as $data){
            $this->assertStringContainsString('Da%phné \'Blake', $data['name']);
        }
    }

    public function testCharactersListFilterToolReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/characters?favoriteItemType=tool');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseIsSuccessful();
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        foreach($responseData as $data){
            $this->assertSame(ItemType::Tool->value, $data['favoriteItemType']);
        }
    }

    public function testCharactersListFilterByEmptyToolReturnsAllCharacters():void
    {
        $this->client->request('GET','/api/characters?favoriteItemType=');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseIsSuccessful();
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(count(CharacterFixtures::CHARACTER_DATA), $responseData);
    }

    public function testCharactersListReturnsEmptyArrayOnInvalidFavoriteItemType():void
    {
        $this->client->request('GET','/api/characters?favoriteItemType=InvalidItemType');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseIsSuccessful();
        $this->assertIsArray($responseData);
        $this->assertEmpty($responseData);
    }

    public function testCharactersListReturnsFilteredResultsWithMultipleFilters():void
    {
        $this->client->request('GET','/api/characters?name=doo&favoriteItemType=food');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseIsSuccessful();
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        foreach($responseData as $data){
            $this->assertStringContainsStringIgnoringCase('doo', $data['name']);
            $this->assertSame(ItemType::Food->value, $data['favoriteItemType']);
        }
    }

    public function testCharactersListReturnsEmptyArrayWithIncompatibleFilters():void
    {
        $this->client->request('GET','/api/characters?name=doo&favoriteItemType=tool');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseIsSuccessful();
        $this->assertIsArray($responseData);
        $this->assertEmpty($responseData);
    }

    public function testCharactersListIgnoreForeignParameterReturningAllCharacters():void
    {
        $this->client->request('GET','/api/characters?foreignParameter=foreignParameterValue');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseIsSuccessful();
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(count(CharacterFixtures::CHARACTER_DATA), $responseData);
    }

    public function testCharactersListReturnsEmptyArrayOnSQLInjection():void
    {
        $this->client->request('GET','/api/characters', ['name' => "' OR 1=1 --"]);
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseIsSuccessful();
        $this->assertIsArray($responseData);
        $this->assertEmpty($responseData);
    }

    //===========================================
    //Test /api/characters/{id}
    //===========================================

    public function testCharacterShowReturnsFilteredResult():void
    {
        $repository = static::getContainer()->get(CharacterRepository::class);
        $characters = $repository->findAll();
        $this->assertNotEmpty($characters);
        $character = $characters[0];
        $id = $character->getId();

        $this->client->request('GET','/api/characters/'.$id);
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('Content-Type', 'application/json');

        $this->assertSame($character->getId(), $responseData['id']);
        $this->assertSame($character->getName(), $responseData['name']);
        $this->assertSame($character->getFavoriteItemType()->value, $responseData['favoriteItemType']);
    }

    public function testCharacterShowReturnsNotFoundOnNonExistantId():void
    {
        $this->client->request('GET','/api/characters/999999');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseStatusCodeSame(404);
    }

    public function testCharacterShowReturnsNotFoundOnNonNumericalId():void
    {
        $this->client->request('GET','/api/characters/abc');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseStatusCodeSame(404);
    }

    public function testCharacterShowReturnsNotFoundOnNegativeId():void
    {
        $this->client->request('GET','/api/characters/-1');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseStatusCodeSame(404);
    }

    public function testCharacterShowRedirectsOnEmptyId():void
    {
        $this->client->request('GET','/api/characters/');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseStatusCodeSame(301);
    }
}