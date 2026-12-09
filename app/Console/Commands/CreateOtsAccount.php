<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateOtsAccount extends Command
{
    protected $signature = 'app:create-ots-account';

    protected $description = 'Create shared OTS account';

    // Ubah username dan password di sini
    private string $username = 'admin';
    private string $password = 'admin123';

    public function handle(): int
    {
        User::updateOrCreate(
            ['username' => $this->username],
            [
                'name' => 'OTS Operator',
                'email' => $this->username . '@intelligate.local',
                'password' => $this->password,
                'role' => 'operator',
            ]
        );

        $this->info('Akun OTS berhasil dibuat atau diperbarui.');
        $this->info('Username: ' . $this->username);

        return self::SUCCESS;
    }
}
