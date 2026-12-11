<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateSuperAdmin extends Command
{
    protected $signature = 'app:create-super-admin';

    protected $description = 'Membuat akun Super Admin';

    public function handle(): int
    {
        if (User::where('is_admin', true)->exists()) {
            $this->error('Akun Admin sudah ada.');

            return self::FAILURE;
        }

        $name = $this->ask('Nama Super Admin');
        $username = $this->ask('Username');

        if (blank($name) || blank($username)) {
            $this->error('Nama dan username wajib diisi.');

            return self::FAILURE;
        }

        if (User::where('username', $username)->exists()) {
            $this->error('Username sudah digunakan.');

            return self::FAILURE;
        }

        $password = $this->secret('Password');
        $confirmation = $this->secret('Konfirmasi Password');

        if (blank($password) || $password !== $confirmation) {
            $this->error('Password kosong atau tidak cocok.');

            return self::FAILURE;
        }

        if (strlen($password) < 8) {
            $this->error('Password minimal 8 karakter.');

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'username' => $username,
            'password' => $password,
            'is_admin' => true,
        ]);

        $this->info('Super Admin berhasil dibuat.');

        return self::SUCCESS;
    }
}
