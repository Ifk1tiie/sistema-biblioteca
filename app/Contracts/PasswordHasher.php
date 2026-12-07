<?php

namespace App\Contracts;

use SensitiveParameter;

interface PasswordHasher extends CryptographicService
{
    public function hash(#[SensitiveParameter] string $password): string;

    public function verify(#[SensitiveParameter] string $password, string $hash): bool;
}
