<?php

namespace App\Services;

use RuntimeException;

/**
 * Lightweight JWT implementation (HS256).
 *
 * Token structure: base64url(header) . "." . base64url(payload) . "." . signature
 */
final class JwtService
{
    public function __construct(
        private string $secret,
    ) {}

    /**
     * Encodes a payload into a signed JWT string.
     *
     * @param array<string, mixed> $payload
     */
    public function encode(array $payload): string
    {
        $header  = $this->base64url(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
        $payload = $this->base64url(json_encode($payload));
        $sig     = $this->sign("{$header}.{$payload}");

        return "{$header}.{$payload}.{$sig}";
    }

    /**
     * Decodes and verifies a JWT string.
     * Throws if signature is invalid or token is expired.
     *
     * @return array<string, mixed>
     * @throws RuntimeException
     */
    public function decode(string $token): array
    {
        $parts = explode('.', $token);

        if (count($parts) !== 3)
            throw new RuntimeException('Invalid token format');

        [$header, $payload, $sig] = $parts;

        if (!hash_equals($this->sign("{$header}.{$payload}"), $sig))
            throw new RuntimeException('Invalid token signature');

        $data = json_decode(base64_decode(strtr($payload, '-_', '+/')), true);

        if (isset($data['exp']) && $data['exp'] < time()) 
            throw new RuntimeException('Token expired');

        return $data;
    }

    private function sign(string $data): string
    {
        return $this->base64url(hash_hmac('sha256', $data, $this->secret, true));
    }

    private function base64url(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
