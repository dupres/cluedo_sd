<?php

namespace App\Tests\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use App\DataFixtures\CardFixtures;
use App\Repository\CardRepository;
use App\Enum\ItemType;

class CardsControllerTest extends WebTestCase
{

    // =========================================
    // Test /api/cards endpoint
    // =========================================

        public function testCardsListReturnsSuccess(): void
        {
            $client = static::createClient();
            $client->request('GET', '/api/cards');

            $this->assertResponseIsSuccessful();
            $this->assertResponseHeaderSame('Content-Type', 'application/json');
        }

        public function testCardsListReturnsAllCards(): void
        {
            $client = static::createClient();
            $client->request('GET', '/api/cards');

            $responseData = json_decode($client->getResponse()->getContent(), true);
            $this->assertIsArray($responseData);
            $this->assertCount(count(CardFixtures::CARD_DATA), $responseData);
        }

        public function testCardsListReturnsJson(): void
        {
            $client = static::createClient();
            $client->request('GET', '/api/cards');

            $this->assertResponseHeaderSame('Content-Type', 'application/json');
        }

        public function testCardsListReturnNotEmptyArray(): void
        {
            $client = static::createClient();
            $client->request('GET', '/api/cards');

            $responseData = json_decode($client->getResponse()->getContent(), true);
            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);
        }

        public function testCardsListFilteredByTypeReturnsOnlyFilteredTypeAsResult(): void
        {
            $client = static::createClient();
            $client->request('GET', '/api/cards?type=monster');

            $responseData = json_decode($client->getResponse()->getContent(), true);
            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);

            foreach ($responseData as $card) {
                $this->assertSame('monster', $card['type']);
            }
        }

        public function testCardsListWithFiltersReturnsFilteredResults(): void
        {
            $client = static::createClient();
            $client->request('GET', '/api/cards?name=Clown&type=monster');

            $responseData = json_decode($client->getResponse()->getContent(), true);
            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);

            foreach ($responseData as $card) {
                $this->assertStringContainsStringIgnoringCase('Clown', $card['name']);
                $this->assertSame('monster', $card['type']);
            }
        }

        public function testCardsListWithFiltersReturnsEmptyResults(): void
        {
            $client = static::createClient();
            $client->request('GET', '/api/cards?name=NonExistentCard&type=monster');

            $responseData = json_decode($client->getResponse()->getContent(), true);
            $this->assertIsArray($responseData);
            $this->assertEmpty($responseData);
        }

        public function testCardsListWithInvalidFiltersReturnsEmptyResults(): void
        {
            $client = static::createClient();
            $client->request('GET', '/api/cards?name=Clown&type=InvalidType');

            $responseData = json_decode($client->getResponse()->getContent(), true);
            $this->assertResponseIsSuccessful();
            $this->assertIsArray($responseData);
            $this->assertEmpty($responseData);
        }

        public function testCardsListWithQuoteInNameReturnsFilteredResults(): void
        {
            $client = static::createClient();
            $client->request('GET', '/api/cards?name=L\'épouvantail');

            $responseData = json_decode($client->getResponse()->getContent(), true);
            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);

            foreach ($responseData as $card) {
                $this->assertStringContainsStringIgnoringCase('L\'épouvantail', $card['name']);
            }
        }

        public function testCardsListFilteredWithJokerInNameReturnsFilteredResults(): void
        {
            $client = static::createClient();
            $client->request('GET', '/api/cards?name=Château%20%25%20Lugubre');

            $responseData = json_decode($client->getResponse()->getContent(), true);
            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);

            foreach ($responseData as $card) {
                $this->assertStringContainsStringIgnoringCase('Château % Lugubre', $card['name']);
            }
        }
        
        public function testCardsListFilteredBySubtitleReturnsFilteredResults(): void
        {
            $client = static::createClient();
            $client->request('GET','/api/cards?subtitle=te');

            $responseData = json_decode($client->getResponse()->getContent(), true);
            $this->assertResponseIsSuccessful();
            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);

            foreach($responseData as $card){
                $this->assertStringContainsString('te', $card['subtitle']);
            }
        }

        public function testCardsListFilteredByItemTypeReturnsFilteredResults(): void{
            $client = static::createClient();
            $client->request('GET','/api/cards?itemType=tool');

            $responseData = json_decode($client->getResponse()->getContent(), true);
            $this->assertResponseIsSuccessful();
            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);

            foreach($responseData as $card){
                $this->assertSame(ItemType::Tool->value, $card["itemType"]);
            }
        }

        public function testCardsListFilteredByItemTypeReturnsEmptyResults():void
        {
            $client = static::createClient();
            $client->request('GET','/api/cards?itemType=InvalidItemType');

            $responseData = json_decode($client->getResponse()->getContent(), true);
            $this->assertResponseIsSuccessful();
            $this->assertIsArray($responseData);
            $this->assertEmpty($responseData);
        }

        public function testCardsListFilteredByItemTypeReturnsAllCardsOnEmptyValue():void
        {
            $client = static::createClient();
            $client->request('GET','/api/cards?itemType=');

            $responseData = json_decode($client->getResponse()->getContent(), true);
            $this->assertResponseIsSuccessful();
            $this->assertIsArray($responseData);
            $this->assertNotEmpty($responseData);

            $this->assertSame(count(CardFixtures::CARD_DATA), count($responseData));
        }

        

    // =========================================
    // Test /api/cards/{id} endpoint
    // =========================================

        public function testCardShowReturnsCardForExistingCard(): void
        {
            $client = static::createClient();

            //Acquiring first existing card id
            $repository = static::getContainer()->get(CardRepository::class);
            $cards = $repository->findAll();
            $this->assertNotEmpty($cards);
            $id = $cards[0]->getId();

            $client->request('GET', '/api/cards/'.$id);

            $this->assertResponseIsSuccessful();
            $this->assertResponseHeaderSame('Content-Type', 'application/json');
        }

        public function testCardShowReturnsCorrectCardData(): void
        {   
            $client = static::createClient();

            $repository = static::getContainer()->get(CardRepository::class);
            $card = $repository->findOneBy(["name"=>"manoir hanté"]);
            $this->assertNotNull($card);

            //Acquiring card data using the API
            $client->request('GET', '/api/cards/'.$card->getId());
            $this->assertResponseIsSuccessful();
            $requestCardData = json_decode($client->getResponse()->getContent(), true);

            //Asserting
            $this->assertSame($card->getId(), $requestCardData['id']);
            $this->assertSame($card->getName(), $requestCardData['name']);
            $this->assertSame($card->getType()->value, $requestCardData['type']);
            $this->assertSame($card->getItemEffect(), $requestCardData['itemEffect']);
            $this->assertSame($card->getItemType()?->value, $requestCardData['itemType']);
            $this->assertSame($card->getSubtitle(), $requestCardData['subtitle']);
        }

        public function testCardShowReturnsCorrectCardDataWithFilledFields(): void
        {   
            $client = static::createClient();

            $repository = static::getContainer()->get(CardRepository::class);
            $card = $repository->findOneBy(["name"=>"Lampe torche"]);
            $this->assertNotNull($card);

            //Acquiring card data using the API
            $client->request('GET', '/api/cards/'.$card->getId());
            $this->assertResponseIsSuccessful();
            $requestCardData = json_decode($client->getResponse()->getContent(), true);

            //Asserting
            $this->assertSame($card->getId(), $requestCardData['id']);
            $this->assertSame($card->getName(), $requestCardData['name']);
            $this->assertSame($card->getType()->value, $requestCardData['type']);
            $this->assertSame($card->getItemEffect(), $requestCardData['itemEffect']);
            $this->assertSame($card->getItemType()?->value, $requestCardData['itemType']);
            $this->assertSame($card->getSubtitle(), $requestCardData['subtitle']);
        }

        public function testCardShowReturnsNotFoundForInvalidId(): void
        {
            $client = static::createClient();
            $client->request('GET', '/api/cards/invalid-id');

            $this->assertResponseStatusCodeSame(404);
        }

        public function testCardShowReturnsNotFoundForNegativeId(): void
        {
            $client = static::createClient();
            $client->request('GET', '/api/cards/-1');

            $this->assertResponseStatusCodeSame(404);
        }

        public function testCardShowReturnsNotFoundForZeroId(): void
        {
            $client = static::createClient();
            $client->request('GET', '/api/cards/0');

            $this->assertResponseStatusCodeSame(404);
            $this->assertResponseHeaderSame('Content-Type', 'application/json');
        }

        public function testCardShowReturnsNotFoundForNonIntegerId(): void
        {
            $client = static::createClient();
            $client->request('GET', '/api/cards/abc');

            $this->assertResponseStatusCodeSame(404);
        }

        public function testCardShowReturns301ForEmptyId(): void
        {
            $client = static::createClient();
            $client->request('GET', '/api/cards/');

            $this->assertResponseStatusCodeSame(301);
        }

        public function testCardShowReturnsNotFoundForNonExistentId(): void
        {
            $client = static::createClient();
            $client->request('GET', '/api/cards/9999');

            $this->assertResponseStatusCodeSame(404);
        }

}
