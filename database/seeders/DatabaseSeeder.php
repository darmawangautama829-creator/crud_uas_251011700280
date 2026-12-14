<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin untuk login (username + password)
        User::updateOrCreate(
            ['username' => 'darmawan'],
            [
                'name' => 'Darmawan Gautama',
                'password' => Hash::make('darmawan123'),
            ]
        );

        $this->call(ParkirSeeder::class);
    }
}