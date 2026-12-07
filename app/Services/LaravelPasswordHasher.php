<?php

namespace App\Services;

use App\Contracts\PasswordHasher;
use Illuminate\Support\Facades\Hash;
use SensitiveParameter;

class LaravelPasswordHasher implements PasswordHasher
{
    public function algorithm(): string
    {
        return (string) config('hashing.driver', 'bcrypt');
    }

    public function hash(#[SensitiveParameter] string $password): string
    {
        return Hash::make($password);
    }

    public function verify(#[SensitiveParameter] string $password, string $hash): bool
    {
        return Hash::check($password, $hash);
    }
}
