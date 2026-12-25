<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    public function login(): void
    {
        $this->validate();
        $this->form->authenticate();
        Session::regenerate();
        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div>
    <div style="margin-bottom:26px">
        <h1>Bon retour !</h1>
        <p class="login-intro">Connectez-vous pour accéder à votre espace administration.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="login">
        <div>
            <label for="email">Adresse e-mail</label>
            <input wire:model="form.email" id="email" type="email" name="email" required autofocus autocomplete="username" placeholder="nom@exemple.fr">
            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
        </div>

        <div style="margin-top:19px">
            <label for="password">Mot de passe</label>
            <input wire:model="form.password" id="password" type="password" name="password" required autocomplete="current-password" placeholder="Votre mot de passe">
            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
        </div>

        <div class="login-options">
            <label for="remember">
                <input wire:model="form.remember" id="remember" type="checkbox" name="remember">
                <span>Se souvenir de moi</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" wire:navigate>Mot de passe oublié ?</a>
            @endif
        </div>

        <button type="submit" class="login-submit" wire:loading.attr="disabled" wire:target="login">
            <span wire:loading.remove wire:target="login">Se connecter</span>
            <span wire:loading wire:target="login">Connexion...</span>
        </button>
    </form>
</div>
