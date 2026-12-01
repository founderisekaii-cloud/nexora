<?php

declare(strict_types=1);

namespace Nexora\Core;

use RuntimeException;

/**
 * Cryptographic helpers using standard PHP primitives (Argon2id/Bcrypt & AEAD encryption).
 */
final class Crypto
{
    public static function hashPassword(string $plainPassword): string
    {
        if (defined('PASSWORD_ARGON2ID')) {
            return password_hash($plainPassword, PASSWORD_ARGON2ID, [
                'memory_cost' => 65536,
                'time_cost' => 4,
                'threads' => 1,
            ]);
        }

        return password_hash($plainPassword, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    public static function verifyPassword(string $plainPassword, string $hash): bool
    {
        return password_verify($plainPassword, $hash);
    }

    public static function needsRehash(string $hash): bool
    {
        $algo = defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT;
        return password_needs_rehash($hash, $algo);
    }

    public static function randomToken(int $bytes = 32): string
    {
        return bin2hex(random_bytes($bytes));
    }

    public static function uuidV4(): string
    {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    /**
     * Authenticated encryption (XChaCha20-Poly1305 via Sodium, or AES-256-GCM via OpenSSL).
     */
    public static function encrypt(string $plaintext): string
    {
        if ($plaintext === '') {
            return '';
        }

        $key = self::resolveKey();

        if (function_exists('sodium_crypto_aead_xchacha20poly1305_ietf_encrypt')) {
            $nonce = random_bytes(SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES);
            $cipher = sodium_crypto_aead_xchacha20poly1305_ietf_encrypt($plaintext, '', $nonce, $key);
            return 'v1:sodium:' . base64_encode($nonce . $cipher);
        }

        if (function_exists('openssl_encrypt')) {
            $iv = random_bytes(12);
            $tag = '';
            $cipher = openssl_encrypt($plaintext, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag, '', 16);
            if ($cipher === false) {
                throw new RuntimeException('OpenSSL encryption failed.');
            }
            return 'v1:aesgcm:' . base64_encode($iv . $tag . $cipher);
        }

        throw new RuntimeException('No supported authenticated encryption extension (sodium or openssl) available.');
    }

    public static function decrypt(string $payload): string
    {
        if ($payload === '') {
            return '';
        }

        $key = self::resolveKey();

        if (str_starts_with($payload, 'v1:sodium:')) {
            if (!function_exists('sodium_crypto_aead_xchacha20poly1305_ietf_decrypt')) {
                throw new RuntimeException('Sodium extension required to decrypt payload.');
            }
            $raw = base64_decode(substr($payload, 10), true);
            if ($raw === false || strlen($raw) <= SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES) {
                throw new RuntimeException('Malformed encrypted payload.');
            }
            $nonce = substr($raw, 0, SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES);
            $cipher = substr($raw, SODIUM_CRYPTO_AEAD_XCHACHA20POLY1305_IETF_NPUBBYTES);
            $plain = sodium_crypto_aead_xchacha20poly1305_ietf_decrypt($cipher, '', $nonce, $key);
            if ($plain === false) {
                throw new RuntimeException('Decryption authentication failed.');
            }
            return $plain;
        }

        if (str_starts_with($payload, 'v1:aesgcm:')) {
            $raw = base64_decode(substr($payload, 10), true);
            if ($raw === false || strlen($raw) <= 28) {
                throw new RuntimeException('Malformed AES-GCM payload.');
            }
            $iv = substr($raw, 0, 12);
            $tag = substr($raw, 12, 16);
            $cipher = substr($raw, 28);
            $plain = openssl_decrypt($cipher, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
            if ($plain === false) {
                throw new RuntimeException('AES-GCM authentication failed.');
            }
            return $plain;
        }

        throw new RuntimeException('Unsupported ciphertext format.');
    }

    private static function resolveKey(): string
    {
        $rawKey = Env::get('APP_ENCRYPTION_KEY', '');
        if ($rawKey === '') {
            throw new RuntimeException('APP_ENCRYPTION_KEY is not configured.');
        }

        if (str_starts_with($rawKey, 'base64:')) {
            $decoded = base64_decode(substr($rawKey, 7), true);
            if ($decoded !== false && strlen($decoded) === 32) {
                return $decoded;
            }
        }

        if (ctype_xdigit($rawKey) && strlen($rawKey) === 64) {
            $decoded = hex2bin($rawKey);
            if ($decoded !== false) {
                return $decoded;
            }
        }

        if (strlen($rawKey) === 32) {
            return $rawKey;
        }

        throw new RuntimeException('APP_ENCRYPTION_KEY must be 32 raw bytes, 64 hex chars, or base64:32-bytes.');
    }
}
