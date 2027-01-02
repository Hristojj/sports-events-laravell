<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="sport-auth-shell">
    <a class="sport-auth-home" href="/" wire:navigate>← Начална страница</a>

    <section class="sport-auth-card">
        <h1 class="sport-auth-title">Регистрация</h1>

        <form wire:submit="register" novalidate class="sport-auth-form">
            <div>
                <x-input-label for="name" value="Име" />
                <x-text-input wire:model="name" id="name" class="sport-field mt-1 block w-full" type="text" name="name" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="email" value="Имейл" />
                <x-text-input wire:model="email" id="email" class="sport-field mt-1 block w-full" type="email" name="email" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" value="Парола" />
                <x-text-input wire:model="password" id="password" class="sport-field mt-1 block w-full" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password_confirmation" value="Повторете паролата" />
                <x-text-input wire:model="password_confirmation" id="password_confirmation" class="sport-field mt-1 block w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <button class="sport-button sport-button-primary w-full" type="submit">
                Създаване на профил
            </button>
        </form>

        <div class="sport-auth-links">
            <a class="sport-auth-link" href="{{ route('login') }}" wire:navigate>Вече имате профил? Вход</a>
        </div>
    </section>
</div>
