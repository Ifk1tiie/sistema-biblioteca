<?php

namespace App\Contracts;

interface DigitalSigner extends CryptographicService
{
    /** @return array{signature: string, key_fingerprint: string} */
    public function sign(string $payload): array;

    public function verify(string $payload, string $signature, string $fingerprint): bool;
}
