<?php

namespace App\Http\Middleware;

use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JwtMiddleware
{
    public function __construct(private JwtService $jwtService)
    {
    }

    /**
     * Validate Bearer JWT token (HS256).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $auth = $request->header('Authorization');

        if (! $auth || ! str_starts_with($auth, 'Bearer ')) {
            return response()->json(['message' => 'Unauthorized (missing token)'], 401);
        }

        $token = trim(substr($auth, 7));

        $payload = $this->jwtService->decode($token);

        if (! $payload) {
            return response()->json(['message' => 'Unauthorized (invalid/expired token)'], 401);
        }

        // Make payload available to controllers
        $request->attributes->set('jwt_payload', $payload);

        return $next($request);
    }
}
