<?php

namespace App\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtService
{
    /**
     * Create a JWT token (HS256) with 30 minutes expiry.
     */
    public function createToken(array $claims = []): string
    {
        $now = time();

        $payload = array_merge([
            'iss' => config('app.url'),
            'iat' => $now,
            // Requirement: access token expire minutes 30
            'exp' => $now + (30 * 60),
        ], $claims);

        return JWT::encode($payload, $this->secret(), 'HS256');
    }

    /**
     * Decode & validate JWT token.
     * Returns payload array when valid, otherwise null.
     */
    public function decode(string $token): ?array
    {
        try {
            $decoded = JWT::decode($token, new Key($this->secret(), 'HS256'));
            return json_decode(json_encode($decoded), true);
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function secret(): string
    {
        $secret = env('JWT_SECRET', '');

        if (! is_string($secret) || trim($secret) === '' || $secret === 'change-me') {
            // Fallback for local testing if env is not set.
            $secret = 'sleepypanda-local-secret';
        }

        return $secret;
    }
}
