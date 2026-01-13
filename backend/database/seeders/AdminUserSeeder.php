<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@example.com');
        $password = env('ADMIN_PASSWORD', 'password');

        $user = User::query()->firstOrNew(['email' => $email]);
        $user->name = 'Administrator';
        $user->role = 'ADMIN';
        $user->is_active = true;
        $user->email_verified_at = $user->email_verified_at ?? now();
        $user->remember_token = $user->remember_token ?? Str::random(10);
        $user->password = Hash::make($password);
        $user->save();
    }
}
