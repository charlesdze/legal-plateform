<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@legalplatform.com',
            'password' => Hash::make('votre_mot_de_passe_ultra_securise'),
            'role' => 'admin', // Ici, on a le droit car c'est le code source
            'email_verified_at' => now(),
        ]);
    }
}