<?php

namespace App\Services;

use App\Contracts\DigitalSigner;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class OpenSslDigitalSigner implements DigitalSigner
{
    private const KEY_FILE = 'loan-key.json';

    public function algorithm(): string
    {
        return 'RSA-SHA256';
    }

    public function initialize(): bool
    {
        return Cache::lock('loan-signing-key-initialization', 30)->block(5, function (): bool {
            $path = Storage::disk('signing')->path(self::KEY_FILE);

            if (File::exists($path)) {
                return false;
            }

            $options = ['private_key_type' => OPENSSL_KEYTYPE_RSA, 'private_key_bits' => 3072];
            $wampConfig = dirname(PHP_BINARY).'/extras/ssl/openssl.cnf';

            if (! getenv('OPENSSL_CONF') && is_file($wampConfig)) {
                $options['config'] = $wampConfig;
            }

            $key = openssl_pkey_new($options);
            if ($key === false || ! openssl_pkey_export($key, $private, null, $options)) {
                throw new RuntimeException('No se pudo generar el par de claves OpenSSL.');
            }

            $public = openssl_pkey_get_details($key);
            if ($public === false) {
                throw new RuntimeException('No se pudo obtener la clave pública.');
            }

            File::ensureDirectoryExists(dirname($path), 0700);
            File::replace($path, json_encode([
                'private' => Crypt::encryptString($private),
                'public' => $public['key'],
            ], JSON_THROW_ON_ERROR), 0600);

            return true;
        });
    }

    public function sign(string $payload): array
    {
        $keys = $this->keys();
        $private = openssl_pkey_get_private(Crypt::decryptString($keys['private']));

        if ($private === false || ! openssl_sign($payload, $signature, $private, OPENSSL_ALGO_SHA256)) {
            throw new RuntimeException('No se pudo firmar el registro.');
        }

        return ['signature' => base64_encode($signature), 'key_fingerprint' => hash('sha256', $keys['public'])];
    }

    public function verify(string $payload, string $signature, string $fingerprint): bool
    {
        $public = $this->keys()['public'];
        $binary = base64_decode($signature, true);

        return $binary !== false && hash_equals(hash('sha256', $public), $fingerprint)
            && openssl_verify($payload, $binary, $public, OPENSSL_ALGO_SHA256) === 1;
    }

    /** @return array{private: string, public: string} */
    private function keys(): array
    {
        $path = Storage::disk('signing')->path(self::KEY_FILE);

        if (! File::exists($path)) {
            throw new RuntimeException('Las claves de firma aún no están configuradas.');
        }

        return json_decode(File::get($path), true, flags: JSON_THROW_ON_ERROR);
    }
}
