<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="sport-auth-shell">
    <a class="sport-auth-home" href="/" wire:navigate>← Начална страница</a>

    <section class="sport-auth-card">
        <h1 class="sport-auth-title">Вход</h1>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form wire:submit="login" novalidate class="sport-auth-form">
            <div>
                <x-input-label for="email" value="Имейл" />
                <x-text-input wire:model="form.email" id="email" class="sport-field mt-1 block w-full" type="email" name="email" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" value="Парола" />
                <x-text-input wire:model="form.password" id="password" class="sport-field mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
            </div>

            <label class="sport-auth-remember">
                <input wire:model="form.remember" id="remember" type="checkbox" name="remember">
                <span>Запомни ме</span>
            </label>

            <x-input-error :messages="$errors->get('form')" />

            <button class="sport-button sport-button-primary w-full" type="submit">
                Вход
            </button>
        </form>

        <div class="sport-auth-links">
            @if (Route::has('password.request'))
                <a class="sport-auth-link" href="{{ route('password.request') }}" wire:navigate>Забравена парола?</a>
            @endif

            <a class="sport-auth-link" href="{{ route('register') }}" wire:navigate>Създаване на профил</a>
        </div>
    </section>
</div>
