<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminCommand extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Membuat akun administrator baru secara aman dan interaktif';

    public function handle(): int
    {
        $this->info('=== Provisioning Akun Administrator RAM Price Intelligence ===');

        $name = $this->ask('Nama lengkap administrator');
        $email = $this->ask('Email administrator');
        $password = $this->secret('Password (minimal 8 karakter)');
        $confirm = $this->secret('Konfirmasi password');

        if ($password !== $confirm) {
            $this->error('Konfirmasi password tidak cocok.');
            return self::FAILURE;
        }

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ], [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', 'unique:admins,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $err) {
                $this->error($err);
            }
            return self::FAILURE;
        }

        $admin = Admin::create([
            'name' => trim($name),
            'email' => strtolower(trim($email)),
            'password' => Hash::make($password),
        ]);

        $this->info("Akun administrator '{$admin->name}' ({$admin->email}) berhasil dibuat.");
        return self::SUCCESS;
    }
}
