<?php

namespace App\Http\Controllers;

use App\Services\CaptchaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(CaptchaService $captcha): View
    {
        return view('auth.login', ['captcha' => $captcha->generate()]);
    }

    public function login(Request $request, CaptchaService $captcha): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'captcha' => ['required', 'numeric'],
        ]);

        if (! $captcha->verify($credentials['captcha'])) {
            return back()->withErrors([
                'captcha' => 'Jawaban captcha salah. Coba lagi.',
            ])->onlyInput('email');
        }

        if (Auth::attempt(
            ['email' => $credentials['email'], 'password' => $credentials['password']],
            $request->boolean('remember')
        )) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}