<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function showLoginForm(): View
    {
        return view('admin-login');
    }

    /**
     * Tampilkan halaman pendaftaran akun.
     */
    public function showRegistrationForm(): View
    {
        return view('auth-register');
    }

    /**
     * Proses percobaan login.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['email'] = mb_strtolower($credentials['email']);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()?->can('access-admin')) {
                return redirect()->intended(route('admin.dashboard'));
            }

            $intendedUrl = $request->session()->get('url.intended');
            $intendedPath = is_string($intendedUrl) ? parse_url($intendedUrl, PHP_URL_PATH) : null;
            $adminPath = parse_url(route('admin.dashboard'), PHP_URL_PATH);

            if (is_string($intendedPath) && is_string($adminPath)
                && ($intendedPath === $adminPath || str_starts_with($intendedPath, rtrim($adminPath, '/').'/'))) {
                $request->session()->forget('url.intended');

                return redirect()->route('home');
            }

            return redirect()->intended(route('home'));
        }

        return back()
            ->withErrors(['email' => 'Email atau password yang Anda masukkan tidak sesuai.'])
            ->onlyInput('email');
    }

    /**
     * Buat akun biasa dan arahkan pemiliknya ke halaman masuk.
     */
    public function register(Request $request): RedirectResponse
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => mb_strtolower($request->input('email'))]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk atau gunakan email lain.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'user',
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Pendaftaran akun berhasil. Silakan masuk dengan email dan password Anda.');
    }

    /**
     * Logout akun yang sedang aktif.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
