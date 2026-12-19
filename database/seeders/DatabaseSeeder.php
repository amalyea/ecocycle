<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Aman untuk website asli: TIDAK ada data demo.
     * Hanya membuat 1 akun admin dari .env (kalau diisi).
     *
     *   php artisan migrate
     *   php artisan db:seed
     *
     * Untuk data demo / presentasi, pakai DemoDataSeeder.
     */
    public function run(): void
    {
        $email    = config('ecocycle.admin.email');
        $password = config('ecocycle.admin.password');

        if (! $email || ! $password) {
            $this->command?->warn('ECOCYCLE_ADMIN_EMAIL / ECOCYCLE_ADMIN_PASSWORD belum diisi di .env, akun admin tidak dibuat.');
            return;
        }

        if (User::where('email', $email)->exists()) {
            $this->command?->info('Akun admin sudah ada, dilewati.');
            return;
        }

        // "role" sengaja tidak mass-assignable, jadi pakai forceCreate().
        User::forceCreate([
            'name'              => config('ecocycle.admin.name', 'Admin EcoCycle'),
            'email'             => $email,
            'password'          => $password,
            'role'              => 'admin',
            'email_verified_at' => now(),
        ]);

        $this->command?->info("Akun admin dibuat: {$email}");
    }
}