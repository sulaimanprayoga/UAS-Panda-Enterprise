<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Default account for testing
        User::firstOrCreate(
            ['email' => 'anthony@gmail.com'],
            [
                'hashed_password' => Crypt::encryptString('admin12345'),
                'created_at' => now(),
                'reset_token' => null,
            ]
        );
    }
}
