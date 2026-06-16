<?php

namespace App\Services;

use App\Contracts\AuthInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService implements AuthInterface
{
    public function register(array $data) : array
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $token = $user->createToken($data['device_name'] ?? 'api-token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ];
    }

    public function login(array $credentials) : array
    {
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Las credenciales no son válidas.'],
            ]);
        }

        $token = $user->createToken($credentials['device_name'] ?? 'api-token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ];
    }

    public function logout() : void
    {
        auth()->user()->tokens()->delete();
    }

    public function refreshToken(array $data) : array
    {
        auth()->user()->tokens()->delete();

        return $this->login([
            'email' => auth()->user()->email,
            'password' => $data['password'],
            'device_name' => $data['device_name'] ?? 'api-token',
        ]);
    }

    public function user() : User
    {
        return auth()->user();
    }
}