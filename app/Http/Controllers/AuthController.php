<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'role' => ['nullable', 'string', 'in:student,lecturer,admin'],
        ]);

        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ])) {
            $user = Auth::user();
            $requestedRole = $credentials['role'] ?? $user->role;

            if ($requestedRole && $user->role !== $requestedRole) {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'This account is not registered as the selected role.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            return redirect()->to($this->getDashboardRouteForRole($user->role));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister(): View
    {
        return view('registration.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'min:8', 'confirmed'],
            'role' => ['required', 'string', 'in:student,lecturer,admin'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
        ]);

        Auth::login($user);

        return redirect()->to($this->getDashboardRouteForRole($user->role));
    }

    protected function getDashboardRouteForRole(string $role): string
    {
        return match ($role) {
            'admin' => route('admin.dashboard'),
            'lecturer' => route('lecturer.dashboard'),
            default => route('student.dashboard'),
        };
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
