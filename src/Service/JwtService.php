<?php

namespace App\Service;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

class JwtService
{
    public function __construct(
        #[Autowire(env: 'JWT_SECRET')] private string $secret,
        #[Autowire(env: 'int:JWT_TTL')] private int $ttl,
    ) {}

    public function generate(int $userId, string $role = 'user'): string
    {
        $now = time();

        return JWT::encode([
            'iss'  => 'mon-site.be',
            'iat'  => $now,
            'exp'  => $now + $this->ttl,
            'sub'  => $userId,
            'role' => $role,
        ], $this->secret, 'HS256');
    }

    /** Lève une exception si le token est invalide ou expiré. */
    public function decode(string $token): object
    {
        return JWT::decode($token, new Key($this->secret, 'HS256'));
    }

    public function getTtl(): int
    {
        return $this->ttl;
    }
}