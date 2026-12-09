<?php

declare(strict_types=1);

namespace App\Tests\Entity;

use PHPUnit\Framework\TestCase;
use App\Entity\User;
use App\Enum\Language;

final class UserTest extends TestCase
{
    public function testGetRolesReturnsRoleUserWhenNoRolesStored(): void
    {
        $user = new User();
        $roles = ['ROLE_USER'];

        $userRoles = $user->getRoles();
        
        $this->assertSame($roles, $userRoles);
    }
    public function testGetRolesReturnsRoleUserRoleAdminForAdminUser(): void
    {
        $user = new User();
        $user->setRoles(['ROLE_ADMIN']);

        $this->assertContains( 'ROLE_USER', $user->getRoles() );
        $this->assertContains( 'ROLE_ADMIN', $user->getRoles() );
        $this->assertCount(2, $user->getRoles());
    }
    public function testGetRolesReturnsUserRoleOnlyOnce(): void
    {
        $user = new User();
        $user->setRoles(['ROLE_USER']);

        $this->assertSame(['ROLE_USER'], $user->getRoles());
    }

    public function testBaseLanguageIsFrench(): void
    {
        $user = new User();
        $this->assertSame(Language::French, $user->getLanguage());
    }
}