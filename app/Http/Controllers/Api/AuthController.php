<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Метод регистрации пользователя
     */
    public function register(RegisterRequest $request)
    {
        $validated = $request->validated();

        $user = User::create($validated);
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ], 201);
   }

   /**
     * Метод авторизации пользователя, опираясь на токен Bearer
     */
   public function login(LoginRequest $request)
   {
       $validated = $request->validated();

       if (!Auth::attempt($validated))
       {
            return response()->json(['message' => 'Неверный email или пароль'], 401);
       }

       $user = Auth::user();
       $token = $user->createToken('api-token')->plainTextToken;

       return response()->json([
           'user' => $user,
           'token' => $token,
       ]);
   }
}
