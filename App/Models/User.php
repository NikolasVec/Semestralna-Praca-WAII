<?php

namespace App\Models;

use Framework\Core\Model;
use Framework\Core\IIdentity;

class User extends Model implements IIdentity
{
    protected static ?string $tableName = 'users';

    protected ?int $id = null;
    protected ?string $username = null;
    protected ?string $password_hash = null;
    protected ?string $role = null;

    // ID pouzivatela
    public function getId(): ?int
    {
        return $this->id;
    }

    // Prihlasovacie meno
    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): void
    {
        $this->username = $username;
    }

    // Hash hesla
    public function getPasswordHash(): ?string
    {
        return $this->password_hash;
    }

    public function setPasswordHash(string $passwordHash): void
    {
        $this->password_hash = $passwordHash;
    }

    // Rola pouzivatela
    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(string $role): void
    {
        $this->role = $role;
    }
    public function getName(): string
    {
        return $this->username ?? '';
    }
}

