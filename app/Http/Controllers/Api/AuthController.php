<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required|string',
            ], [
                'email.required' => 'O email é obrigatório.',
                'email.email' => 'O email deve ser válido.',
                'password.required' => 'A senha é obrigatória.',
            ]);

            if ($validator->fails()) {
                return ApiResponse::validationError($validator->errors());
            }

            $credentials = $request->only('email', 'password');

            if (!Auth::attempt($credentials)) {
                return ApiResponse::unauthorized('Credenciais inválidas');
            }

            $user = Auth::user();
            $token = $user->createToken('API Token')->plainTextToken;

            return ApiResponse::success([
                'user' => $user,
                'token' => $token,
                'token_type' => 'Bearer'
            ], 'Login realizado com sucesso');

        } catch (\Exception $e) {
            return ApiResponse::error('Erro ao realizar login: ' . $e->getMessage());
        }
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();

            return ApiResponse::success(null, 'Logout realizado com sucesso');
        } catch (\Exception $e) {
            return ApiResponse::error('Erro ao realizar logout: ' . $e->getMessage());
        }
    }

    public function me(Request $request)
    {
        try {
            $user = $request->user();
            return ApiResponse::success($user, 'Usuário autenticado');
        } catch (\Exception $e) {
            return ApiResponse::error('Erro ao buscar usuário: ' . $e->getMessage());
        }
    }

    public function refresh(Request $request)
    {
        try {
            $user = $request->user();
            $user->currentAccessToken()->delete();
            $token = $user->createToken('API Token')->plainTextToken;

            return ApiResponse::success([
                'user' => $user,
                'token' => $token,
                'token_type' => 'Bearer'
            ], 'Token renovado com sucesso');
        } catch (\Exception $e) {
            return ApiResponse::error('Erro ao renovar token: ' . $e->getMessage());
        }
    }
}