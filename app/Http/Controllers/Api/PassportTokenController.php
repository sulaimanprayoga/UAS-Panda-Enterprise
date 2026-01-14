<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class PassportTokenController extends Controller
{
    /**
     * POST /api/passport/token
     * Body: { "email": "...", "password": "..." }
     *
     * Note: requires `php artisan passport:install` (keys & clients).
     */
    public function issue(Request $request)
    {
        $email = (string) $request->input('email', '');
        $password = (string) $request->input('password', '');

        if (trim($email) === '' || trim($password) === '') {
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

        $tokenResult = $user->createToken('SleepyPanda Personal Token');

        return response()->json([
            'token_type' => 'Bearer',
            'access_token' => $tokenResult->accessToken,
        ]);
    }

    /**
     * GET /api/passport/me (Authorization: Bearer <passport_token>)
     */
    public function me(Request $request)
    {
        return response()->json([
            'user' => $request->user(),
        ]);
    }
}
