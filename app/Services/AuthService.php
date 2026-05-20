<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    /**
     * web login: starts a session if the credentials are valid.
     */
    public function webLogin(array $credentials, bool $remember = false): User
    {
        if (! Auth::attempt($credentials, $remember)) {
            throw new AuthenticationException('Invalid email or password.');
        }

        request()->session()->regenerate();

        /** @var User $user */
        $user = Auth::user();

        return $user;
    }

    public function webLogout(): void
    {
        Auth::guard('web')->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }

    /**
     * api login: returns a Sanctum token if the credentials are valid.
     *
     * @return array{user: User, token: string}
     */
    public function apiLogin(array $credentials, ?string $deviceName = null): array
    {
        $user = User::query()->where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw new AuthenticationException('Invalid email or password.');
        }

        $token = $user->createToken($deviceName ?? 'api-token')->plainTextToken;

        return ['user' => $user, 'token' => $token];
    }

    public function apiLogout(User $user): void
    {
        // only kill the token used for this request, not every device
        $user->currentAccessToken()?->delete();
    }
}
