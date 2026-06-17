<?php

use Illuminate\Database\Seeder;
use App\User;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
                'type' => 1,
                'category' => 1,
                'district' => 1,
                'post' => 1,
                'setting' => 1,
                'gallery' => 1,
                'ads' => 1,
                'role' => 1,
                'allpost' => 1,
            ]
        );

        $this->command->info('Admin user created: admin@admin.com / password');
    }
}
