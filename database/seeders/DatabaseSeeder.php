<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('username', 'admin')
            ->orWhere('email', 'admin@agendaku.test')
            ->first();

        if (!$admin) {
            User::create([
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@agendaku.test',
                'password' => Hash::make('AgendaKu123!'),
            ]);
        } elseif (empty($admin->username)) {
            $admin->username = 'admin';
            $admin->save();
        }
    }
}