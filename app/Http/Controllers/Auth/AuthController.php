<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('pages.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();
            $message = 'Selamat datang kembali, '.$user->name.'!';

            $targetRoute = match ($user->role) {
                'admin' => 'admin.dashboard',
                'editor' => 'editor.dashboard', // Sesuaikan dengan nama route di routes/web.php
                'writer' => 'writer.dashboard',
                default => 'home',
            };

            return redirect()->intended(route($targetRoute))
                ->with('success', $message);
        }

        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect(route('home'))
            ->with('success', 'Anda telah berhasil keluar.');
    }
}
