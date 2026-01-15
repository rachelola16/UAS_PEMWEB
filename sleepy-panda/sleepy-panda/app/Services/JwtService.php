<?php

namespace App\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use App\Models\User;

class JwtService
{
    /**
     * Generate JWT Token with HS256 algorithm
     * Token expires in 30 minutes as per requirement
     */
    public static function generateToken(User $user): string
    {
        $key = config('jwt.secret', env('JWT_SECRET', 'your-secret-key'));
        $ttl = config('jwt.ttl', 30); // 30 minutes

        $payload = [
            'iss' => config('app.url'),
            'sub' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
            'iat' => time(),
            'exp' => time() + ($ttl * 60), // Convert to seconds
        ];

        return JWT::encode($payload, $key, 'HS256');
    }

    /**
     * Decode and verify JWT Token
     */
    public static function decodeToken(string $token): ?object
    {
        try {
            $key = config('jwt.secret', env('JWT_SECRET', 'your-secret-key'));
            return JWT::decode($token, new Key($key, 'HS256'));
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Validate token and return user
     */
    public static function validateToken(string $token): ?User
    {
        $decoded = self::decodeToken($token);
        
        if (!$decoded) {
            return null;
        }

        // Check if token has expired
        if ($decoded->exp < time()) {
            return null;
        }

        return User::find($decoded->sub);
    }

    /**
     * Refresh token - generate new token with extended expiry
     */
    public static function refreshToken(string $token): ?string
    {
        $user = self::validateToken($token);
        
        if (!$user) {
            return null;
        }

        return self::generateToken($user);
    }
}
