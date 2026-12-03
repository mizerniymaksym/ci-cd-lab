<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Concerns\ValidationMessages;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class WebAuthController extends Controller
{
    use ValidationMessages;

    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], $this->messages(), $this->authAttributes());

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Новий ідентифікатор сесії після входу — захист від атаки Session Fixation
            $request->session()->regenerate();

            // intended() повертає на сторінку, з якої гостя перекинуло на /login
            return redirect()->intended(route('places.index'))
                ->with('success', 'Ви успішно увійшли в систему.');
        }

        return back()
            ->withErrors(['email' => 'Невірна електронна пошта або пароль.'])
            ->onlyInput('email');
    }

    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], $this->messages(), $this->authAttributes());

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('places.index')
            ->with('success', "Вітаємо, {$user->name}! Реєстрацію завершено.");
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        // Знищуємо дані сесії та видаємо новий CSRF-токен
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Ви вийшли із системи.');
    }

    private function authAttributes(): array
    {
        return [
            'name' => 'Імʼя',
            'email' => 'Електронна пошта',
            'password' => 'Пароль',
        ];
    }
}
