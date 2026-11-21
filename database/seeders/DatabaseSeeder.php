<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@asylummurales.com');
        $password = env('ADMIN_PASSWORD') ?: Str::password(16, symbols: false);

        $user = User::firstOrNew(['email' => $email]);
        if (! $user->exists) {
            $user->fill(['name' => 'Administrador', 'password' => $password, 'role' => User::ROLE_ADMIN])->save();
            $this->command?->warn("Usuario del back office: {$email} / {$password}  (cambiá la contraseña al entrar)");
        }

        $this->call([
            SettingsSeeder::class,
            ContentSeeder::class,
        ]);
    }
}
