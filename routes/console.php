<?php

use App\\Models\\User;
use Illuminate\\Foundation\\Inspiring;
use Illuminate\\Support\\Facades\\Artisan;
use Illuminate\\Support\\Facades\\Hash;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Création sécurisée du compte administrateur de production
|--------------------------------------------------------------------------
*/

Artisan::command('app:create-admin', function () {
    $email = 'siderouahab@gmail.com';

    $name = trim((string) $this->ask('Nom affiché pour le compte administrateur'));

    if ($name === '') {
        $this->error('Le nom ne peut pas être vide.');
        return 1;
    }

    $password = (string) $this->secret('Choisis un mot de passe (12 caractères minimum)');
    $confirmation = (string) $this->secret('Confirme le mot de passe');

    if (strlen($password) < 12) {
        $this->error('Le mot de passe doit contenir au moins 12 caractères.');
        return 1;
    }

    if (! hash_equals($password, $confirmation)) {
        $this->error('Les mots de passe ne correspondent pas.');
        return 1;
    }

    $user = User::firstOrNew(['email' => $email]);
    $user->name = $name;
    $user->password = Hash::make($password);
    $user->is_admin = true;
    $user->email_verified_at = now();
    $user->save();

    $this->info("Le compte administrateur {$email} est prêt.");
    return 0;
})->purpose('Créer ou réinitialiser le compte administrateur de production');
