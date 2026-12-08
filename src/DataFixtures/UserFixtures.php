<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Enum\Language;

class UserFixtures extends Fixture
{
    public const LIST = [
        ['fixture_ref'=>'user_1', 'username'=>'alphaGamer','language'=>Language::French,'password'=>'mustNotShow','email'=>'mustNotShow1@mail.fr'], // First value, language french
        ['fixture_ref'=>'user_2', 'username'=>'alphaGamerBis','language'=>Language::English,'password'=>'mustNotShow','email'=>'mustNotShow2@mail.fr'], // Same name as first value, language not french
        ['fixture_ref'=>'user_3', 'username'=>'secondPlayer','language'=>Language::French,'password'=>'mustNotShow','email'=>'mustNotShow3@mail.fr'], // Other language french
        ['fixture_ref'=>'user_4', 'username'=>'andré legaz1','language'=>Language::French,'password'=>'mustNotShow','email'=>'mustNotShow4@mail.fr'], // Username without special symbols
        ['fixture_ref'=>'user_5', 'username'=>'andré%legaz1','language'=>Language::French,'password'=>'mustNotShow','email'=>'mustNotShow5@mail.fr'], // Username with % symbol
        ['fixture_ref'=>'user_6', 'username'=>'jérémy\'spoutz','language'=>Language::French,'password'=>'mustNotShow','email'=>'mustNotShow6@mail.fr'], // Username with ' symbol
        ['fixture_ref'=>'user_7', 'username'=>'simon_bellevue','language'=>Language::French,'password'=>'mustNotShow','email'=>'mustNotShow7@mail.fr'], // Username with _ symbol
    ];

    public function load(ObjectManager $manager):void
    {
        foreach(self::LIST as $data){
            $user = new User();
            $user->setUsername($data['username']);
            $user->setLanguage($data['language']);
            $user->setPassword($data['password']);
            $user->setEmail($data['email']);
            $manager->persist($user);
        }
        $manager->flush();
    }
}