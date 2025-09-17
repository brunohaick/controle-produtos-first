<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{

    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(LoginRequest $request): RedirectResponse
    {
        $username = $request->input('username');
        $password = $request->input('password');

        $user_on_database = User::where('username', '=', $username)->first();

        if ($user_on_database && Auth::attempt(['username' => $username, 'password' => $password])) {
            // Criar token Sanctum para API
            $token = $user_on_database->createToken('auth-token')->plainTextToken;
            
            return redirect()->intended(route('produtos.index'))
                ->with('success', 'Login realizado com sucesso!');
        }

        return redirect(route('login'))->with('failed', 'Credenciais incorretas');
    }

    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            Auth::user()->tokens()->delete();
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect(route('login'));
    }
}
