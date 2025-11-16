<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class EnsureAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure users table exists before operating on it
        if (!Schema::hasTable('users')) {
            $this->command->info('Table `users` does not exist. Skipping EnsureAdminSeeder.');
            return;
        }

        // If the is_admin column is missing, add it (helps when migrations failed before)
        if (!Schema::hasColumn('users', 'is_admin')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_admin')->default(false)->after('email');
            });
            $this->command->info('Added `is_admin` column to `users` table.');
        }

        // Determine admin credentials from env or defaults
        $email = env('ADMIN_EMAIL', 'admin@example.com');
        $password = env('ADMIN_PASSWORD', 'password');
        $name = env('ADMIN_NAME', 'Administrator');

        $user = User::where('email', $email)->first();

        if ($user) {
            $user->is_admin = 1;
            $user->save();
            $this->command->info("Updated existing user {$email} to is_admin=1");
        } else {
            // Create user then set is_admin (User model may not allow mass assignment for is_admin)
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
            ]);
            $user->is_admin = 1;
            $user->save();
            $this->command->info("Created admin user {$email} (password from ADMIN_PASSWORD env).");
        }
    }
}
