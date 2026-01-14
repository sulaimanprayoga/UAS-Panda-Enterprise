<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\JwtService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class JwtAuthController extends Controller
{
    public function __construct(private JwtService $jwtService)
    {
    }

    /**
     * POST /api/jwt/login
     * Body: { "email": "...", "password": "..." }
     */
    public function login(Request $request)
    {
        $email = (string) $request->input('email', '');
        $password = (string) $request->input('password', '');

        if (trim($email) === '' || trim($password) === '') {
            return response()->json(['message' => 'username/password incorrect'], 422);
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || str_contains(strtolower($email), '@ganteng.com')) {
            return response()->json(['message' => 'username/password incorrect'], 422);
        }

        if (mb_strlen($password) < 8) {
            return response()->json(['message' => 'username/password incorrect'], 422);
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            return response()->json(['message' => 'username/password incorrect'], 401);
        }

        try {
            $plain = Crypt::decryptString($user->hashed_password);
        } catch (\Throwable $e) {
            return response()->json(['message' => 'username/password incorrect'], 401);
        }

        if (! hash_equals($plain, $password)) {
            return response()->json(['message' => 'username/password incorrect'], 401);
        }

        // Requirement: HS256 + expire 30 minutes
        $token = $this->jwtService->createToken([
            'sub' => (string) $user->id,
            'email' => $user->email,
        ]);

        return response()->json([
            'token_type' => 'Bearer',
            'access_token' => $token,
            'expires_in' => 30 * 60,
        ]);
    }

    /**
     * GET /api/jwt/me (Authorization: Bearer <token>)
     */
    public function me(Request $request)
    {
        $payload = $request->attributes->get('jwt_payload');

        return response()->json([
            'payload' => $payload,
        ]);
    }
}
