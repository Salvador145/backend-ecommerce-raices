<?php

namespace App\Http\Controllers\Api;

use App\Services\AuthService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'string', Password::defaults()],
            'device_name' => 'nullable|string|max:255',
        ]);

        return response()->json($this->authService->register($data), 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
            'device_name' => 'nullable|string|max:255',
        ]);

        return response()->json($this->authService->login($credentials), 200);
    }

    public function logout()
    {
        $this->authService->logout();

        return response()->json(['message' => 'Sesión cerrada correctamente.'], 200);
    }

    public function refreshToken(Request $request)
    {
        $data = $request->validate([
            'password' => 'required|string',
            'device_name' => 'nullable|string|max:255',
        ]);

        return response()->json($this->authService->refreshToken($data), 200);
    }

    public function user(Request $request)
    {
        return response()->json($request->user(), 200);
    }
}
