<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = new User();
    }

    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required',
                'password' => 'required',
            ]);
            $user = $this->user->getAuthByEmail($request->email);
            if (!$user['data'] || !Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
                return response()->failed('Pastikan Email atau Username dan Password Anda benar', 401);
            }

            $token = $user->createToken('authToken')->plainTextToken;
            return response()->success([
                'user' => $user['data'],
                'access_token' => $token,
            ], 200);
        } catch (\Exception $exception) {
            return response()->failed($exception->getMessage(), 505);
        }
    }

    public function logout(Request $request)
    {
        try {
            $user = $request->user();
            $user->tokens()->delete();
            return response()->success('Logout berhasil', 200);
        } catch (\Exception $exception) {
            return response()->failed('Terjadi kesalahan saat logout: ' . $exception->getMessage(), 505);
        }
    }
}
