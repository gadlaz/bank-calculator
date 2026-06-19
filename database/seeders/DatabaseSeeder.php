<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        User::updateOrCreate(
            ['email' => 'admin@bank.local'],
            [
                'name'     => 'Администратор',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@bank.local'],
            [
                'name'     => 'Иван Иванов',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ]
        );

        $this->call([
            CalculatorSeeder::class,
        ]);
    }
}
