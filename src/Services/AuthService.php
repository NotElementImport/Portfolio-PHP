<?php

namespace App\Services;

use App\Dto\CredentialDto;
use App\Models\UserModel;
use DomainException;
use Illuminate\Cache\Repository as Cache;
use RuntimeException;

final class AuthService
{
    private const ACCESS_TTL  = 900;        // 15 minutes
    private const REFRESH_TTL = 7 * 86400;  // 7 days

    private const KEY_REFRESH   = 'auth:refresh:';
    private const KEY_BLACKLIST = 'auth:blacklist:';

    public function __construct(
        private UserService $users,
        private JwtService  $jwt,
        private Cache       $cache,
    ) {}

    /**
     * Authenticates user and returns access + refresh tokens.
     *
     * @return array{access_token: string, refresh_token: string}
     * @throws DomainException
     */
    public function login(string $username, string $password): array
    {
        $user = $this->users->authenticate($username, $password);

        return [
            'access_token'  => $this->issueAccess($user),
            'refresh_token' => $this->issueRefresh($user),
        ];
    }

    /**
     * Issues a new access token from a valid refresh token.
     *
     * @throws RuntimeException
     */
    public function refresh(string $refreshToken): string
    {
        $payload = $this->jwt->decode($refreshToken);

        if (($payload['type'] ?? '') !== 'refresh')
            throw new RuntimeException('Invalid token type');

        $userId = $this->cache->get(self::KEY_REFRESH . $refreshToken)
            ?: throw new RuntimeException('Refresh token revoked or expired');

        return $this->issueAccess($this->users->getById((int) $userId));
    }

    /**
     * Revokes access token (blacklist) and refresh token.
     *
     * @throws RuntimeException
     */
    public function logout(string $accessToken, string $refreshToken): void
    {
        $payload = $this->jwt->decode($accessToken);

        $ttl = ($payload['exp'] ?? time()) - time();
        if ($ttl > 0) {
            $this->cache->put(self::KEY_BLACKLIST . $accessToken, '1', $ttl);
        }

        $this->cache->forget(self::KEY_REFRESH . $refreshToken);
    }

    /**
     * Validates an access token: signature, expiry, type and blacklist.
     * Returns a CredentialDto with the user ID — no DB hit.
     *
     * @throws RuntimeException on any validation failure
     */
    public function readTokenOrFail(string $accessToken): CredentialDto
    {
        $payload = $this->jwt->decode($accessToken);

        if (($payload['type'] ?? '') !== 'access')
            throw new RuntimeException('Invalid token type');

        if ($this->cache->has(self::KEY_BLACKLIST . $accessToken))
            throw new RuntimeException('Token has been revoked');

        return new CredentialDto((int) $payload['sub']);
    }

    /**
     * Checks whether an access token has been revoked.
     */
    public function isBlacklisted(string $accessToken): bool
    {
        return $this->cache->has(self::KEY_BLACKLIST . $accessToken);
    }

    private function issueAccess(UserModel $user): string
    {
        return $this->jwt->encode([
            'sub'  => $user->id,
            'type' => 'access',
            'iat'  => time(),
            'exp'  => time() + self::ACCESS_TTL,
        ]);
    }

    private function issueRefresh(UserModel $user): string
    {
        $token = $this->jwt->encode([
            'sub'  => $user->id,
            'type' => 'refresh',
            'iat'  => time(),
            'exp'  => time() + self::REFRESH_TTL,
        ]);

        $this->cache->put(self::KEY_REFRESH . $token, $user->id, self::REFRESH_TTL);

        return $token;
    }
}
