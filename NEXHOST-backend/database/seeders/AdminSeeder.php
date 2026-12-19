<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name'     => 'Administrator',
                'email'    => 'admin@nexhost.test',
                'password' => 'admin12345',
                'role'     => 'admin',
                'status'   => 'active',
            ]
        );
    }
}
