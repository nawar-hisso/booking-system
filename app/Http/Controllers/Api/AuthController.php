<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ApiLoginRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Authentication
 */
class AuthController extends Controller
{
    public function __construct(private readonly AuthService $auth)
    {
    }

    /**
     * Login.
     *
     * Exchange email + password for a Sanctum bearer token.
     *
     * @unauthenticated
     *
     * @bodyParam email string required The user's email. Example: demo@example.com
     * @bodyParam password string required The user's password. Example: password
     * @bodyParam device_name string An optional label for the token. Example: postman
     *
     * @response 200 {
     *   "user": {"id": 1, "name": "Demo User", "email": "demo@example.com"},
     *   "token": "1|abcdef123456...",
     *   "token_type": "Bearer"
     * }
     * @response 401 {"message": "Invalid email or password."}
     */
    public function login(ApiLoginRequest $request): JsonResponse
    {
        $result = $this->auth->apiLogin(
            $request->only('email', 'password'),
            $request->input('device_name'),
        );

        return response()->json([
            'user' => [
                'id' => $result['user']->id,
                'name' => $result['user']->name,
                'email' => $result['user']->email,
            ],
            'token' => $result['token'],
            'token_type' => 'Bearer',
        ], 200);
    }

    /**
     * Logout.
     *
     * Revoke the current bearer token.
     *
     * @authenticated
     *
     * @response 204 {}
     */
    public function logout(Request $request): JsonResponse
    {
        $this->auth->apiLogout($request->user());

        return response()->json([], 204);
    }
}
