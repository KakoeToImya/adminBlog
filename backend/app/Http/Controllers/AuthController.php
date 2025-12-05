<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(LoginRequest $request){
        if(!Auth::attempt($request->validated())){
            return response()->json(['error' => 'Неверный логин или пароль'], 401);
        }
        $user = Auth::user();

        if(!$user->is_admin){
            auth()->logout();
            return response()->json(['error'=>'доступ только для администрации'],403);

        }

        $token = $user->createToken('admin-token');

        return response()->json([
            'token' => $token->plainTextToken,
            'user' => $user,
        ]);
    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message'=>'вы вышли']);
    }

    public function me(Request $request){
        return response()->json($request->user());
    }
}
