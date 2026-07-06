<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    public function attemptLogin(array $credentials): ?User
    {
        if (! Auth::attempt($credentials)) {
            return null;
        }

        return Auth::user();
    }

    public function createToken(User $user): string
    {
        return $user->createToken('api-token')->plainTextToken;
    }
}
