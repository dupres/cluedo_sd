<?php

namespace App\Tests\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use App\DataFixtures\UserFixtures;
use App\Repository\UserRepository;
use App\Enum\Language;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use PHPUnit\Framework\Attributes\DataProvider;

class UsersControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    public function setUp():void
    {
        $this->client = static::createClient();
    }

    // =======================================
    // Tests /api/users endpoint
    // =======================================

    public function testUsersListReturnsSuccess():void
    {
        $this->client->request('GET', '/api/users');
        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('Content-Type', 'application/json');
    }

    public function testUsersListReturnsAllUsersWithExpectedShapes(): void
    {
        $this->client->request('GET','/api/users');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(count(UserFixtures::LIST), $responseData);

        $allowedLanguages = [];
        foreach(Language::cases() as $language){
            $allowedLanguages[] = $language->value;
        }
        foreach($responseData as $data){
            $this->assertNotNull($data['username']);
            $this->assertNotNull($data['language']);
            $this->assertNull($data['password']);
            $this->assertNull($data['email']);

            $this->assertIsString($data['username']);
            $this->assertIsString($data['language']);
        }
    }

    public static function userParametersNameProvider():array
    {
        return [["username"],["language"]];
    }
    #[DataProvider('userParametersNameProvider')]
    public function testUsersListFilteredByNullFilterReturnsBadRequest(string $userParameterName): void
    {
        $this->client->request('GET','/api/users?'.$userParameterName."=");
        $this->assertResponseStatusCodeSame(400, "Parameter ".$userParameterName." null must return 400 Bad Request, ".$this->client->getResponse()->getStatusCode()." returned");
    }

    // Username
    public function testUsersListFilteredByNameReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/users?username=Gamer');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseIsSuccessful();
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(2, $responseData);
        foreach($responseData as $data){
            $this->assertStringContainsString('Gamer', $data['username']);
        }
    }

    public function testUsersListFilteredByNameReturnsFilteredResultsIgnoringLetterCase():void
    {
        $this->client->request('GET','/api/users?username=gAmEr');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseIsSuccessful();
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(2, $responseData);
        foreach($responseData as $data){
            $this->assertStringContainsString('Gamer', $data['username']);
        }
    }

    public function testUsersListFilterNameAcceptsSpecialCharacterPercent():void
    {
        $this->client->request('GET','/api/users?username=andré%legaz1');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseIsSuccessful();
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(1, $responseData);
        foreach($responseData as $data){
            $this->assertSame('andré%legaz1', $data['username']);
        }
    }

    public function testUsersListFilterNameAcceptsSpecialCharacterUnderscore():void
    {
        $this->client->request('GET','/api/users?username=simon_bellevue');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseIsSuccessful();
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(1, $responseData);
        foreach($responseData as $data){
            $this->assertSame('simon_bellevue', $data['username']);
        }
    }

    public function testUsersListFilterNameAcceptsSpecialCharacterQuote():void
    {
        $this->client->request('GET','/api/users?username=jérémy\'spoutz');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseIsSuccessful();
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(1, $responseData);
        foreach($responseData as $data){
            $this->assertSame('jérémy\'spoutz', $data['username']);
        }
    }
    
    // Language
    public function testUsersListFilteredByLanguageReturnsFilteredResults():void
    {
        $this->client->request('GET','/api/users?language=fr');
        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertResponseIsSuccessful();
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertCount(10, $responseData);
        foreach($responseData as $data){
            $this->assertSame(Language::French->value, $data['language']);
        }
    }

    public function testUsersListFilteredByInvalidLanguageReturnsBadRequest():void
    {
        $this->client->request('GET','/api/users?language=invalidValue');
        $this->assertResponseStatusCodeSame(400);
    }

    // =======================================
    // Tests /api/users/{id} endpoint
    // =======================================

    public function testUsersShowReturnsFilteredResult():void
    {
        $repository = static::getContainer()->get(UserRepository::class);
        $users = $repository->findAll();
        $this->assertNotEmpty($users);
        $user = $users[0];

        $this->client->request('GET','/api/users/'.$user->getId());

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('Content-Type', 'application/json');

        $responseData = json_decode($this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertNotEmpty($responseData);
        $this->assertSame($user->getId(), $responseData['id']);
        $this->assertSame($user->getUsername(), $responseData['username']);
        $this->assertSame($user->getLanguage()->value, $responseData['language']);
    }

    public function testUsersShowReturnsNotFoundOnNonExistantId():void{
        $this->client->request('GET','/api/users/999999999');
        $this->assertResponseStatusCodeSame(404);
    }

    public function testUserShowReturnsNotFoundOnNonNumericalId():void
    {
        $this->client->request('GET','/api/users/abc');
        $this->assertResponseStatusCodeSame(404);
    }

    public function testUserShowReturnsNotFoundOnNegativeId():void
    {
        $this->client->request('GET','/api/users/-1');
        $this->assertResponseStatusCodeSame(404);
    }

    public function testUserShowRedirectsOnEmptyId():void
    {
        $this->client->request('GET','/api/users/');
        $this->assertResponseStatusCodeSame(301);
    }


}