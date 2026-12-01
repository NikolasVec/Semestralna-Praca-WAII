<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

class DbAuthenticator extends SessionAuthenticator
{
    protected function authenticate(
        string $username,
        string $password
    ): ?IIdentity {

        // Vyhladame pouzivatela podla prihlasovacieho mena
        $user = User::getAll(
            '`username` = ?',
            [$username]
        )[0] ?? null;

        // Overime existenciu pouzivatela a spravnost hesla
        if (
            $user !== null &&
            password_verify($password, $user->getPasswordHash())
        ) {
            return $user;
        }

        // Nespravne prihlasovacie udaje
        return null;
    }
}

