<?php

namespace App\Contracts;

use App\Models\User;

interface AuthInterface
{
    public function register(array $data) : array;
    public function login(array $credentials) : array;
    public function logout() : void;
    public function refreshToken(array $data) : array;
    public function user() : User;
}