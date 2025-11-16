<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = 'firdaosa@gmail.com';

        $user = User::where('email', $email)->first();

        if ($user) {
            $user->is_admin = 1;
            $user->save();
            $this->command->info("Updated existing user {$email} to is_admin=1");
            return;
        }

        // create a fallback admin user for local development
        $user = User::create([
            'name' => 'admin',
            'email' => $email,
            'password' => Hash::make('password'),
            'is_admin' => 1,
        ]);

        $this->command->info("Created admin user {$email} with password 'password'");
    }
}
