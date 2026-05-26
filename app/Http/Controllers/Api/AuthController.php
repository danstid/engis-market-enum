<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * POST /api/auth/login
     *
     * Accepts phone or email + password.
     * Returns a Sanctum token with abilities scoped to the user's role.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->credentials();

        $user = User::where(array_key_first($credentials), $credentials[array_key_first($credentials)])
            ->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'login' => ['The provided credentials are incorrect.'],
            ]);
        }

        if (! $user->is_active) {
            return response()->json([
                'message' => 'Your account has been deactivated. Contact the administrator.',
            ], 403);
        }

        // Revoke previous tokens for same device to prevent token accumulation
        $deviceName = $request->device_name ?? 'api-client';
        $user->tokens()->where('name', $deviceName)->delete();

        // Build token abilities from user permissions
        $abilities = $user->getAllPermissions()->pluck('name')->toArray();

        $token = $user->createToken($deviceName, $abilities);

        AuditLog::record('login', $user, [], ['device' => $deviceName, 'ip' => $request->ip()]);

        return response()->json([
            'message'      => 'Login successful.',
            'token'        => $token->plainTextToken,
            'token_type'   => 'Bearer',
            'expires_in'   => null, // Sanctum tokens don't expire by default; configure in sanctum.php
            'user'         => new UserResource($user->load('enumerator')),
        ]);
    }

    /**
     * POST /api/auth/logout
     */
    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        // Revoke the current token only
        $request->user()->currentAccessToken()->delete();

        AuditLog::record('logout', $user, [], ['ip' => $request->ip()]);

        return response()->json(['message' => 'Logged out successfully.']);
    }

    /**
     * GET /api/auth/me
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load('enumerator');

        return response()->json([
            'user' => new UserResource($user),
        ]);
    }

    /**
     * POST /api/auth/refresh
     *
     * Sanctum doesn't have JWT-style refresh, so we revoke the current
     * token and issue a new one with the same abilities.
     */
    public function refresh(Request $request): JsonResponse
    {
        $user        = $request->user();
        $currentToken = $user->currentAccessToken();
        $deviceName  = $currentToken->name;
        $abilities   = $currentToken->abilities;

        // Revoke old token
        $currentToken->delete();

        // Issue new token with same abilities
        $newToken = $user->createToken($deviceName, $abilities);

        AuditLog::record('token_refresh', $user, [], ['ip' => $request->ip()]);

        return response()->json([
            'message'    => 'Token refreshed.',
            'token'      => $newToken->plainTextToken,
            'token_type' => 'Bearer',
        ]);
    }

    /**
     * POST /api/auth/logout-all
     *
     * Revoke all tokens for the user (all devices).
     */
    public function logoutAll(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->tokens()->delete();

        AuditLog::record('logout_all_devices', $user, [], ['ip' => $request->ip()]);

        return response()->json(['message' => 'Logged out from all devices.']);
    }
}
