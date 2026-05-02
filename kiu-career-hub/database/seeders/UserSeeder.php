<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Plain text is fine: User model uses 'password' => 'hashed' cast.
        User::updateOrCreate(
            ['email' => 'admin@kiu.test'],
            [
                'name' => 'KIU Admin',
                'password' => 'password',
            ]
        );
    }
}

