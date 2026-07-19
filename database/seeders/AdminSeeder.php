<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@lldikti4.or.id'],
            [
                'name'     => 'Administrator GRADASI',
                'email'    => 'admin@lldikti4.or.id',
                'password' => Hash::make('gradalldik4si!'),
                'role'     => 'admin',
            ]
        );

        $this->command->info('Admin user seeded: admin@lldikti4.or.id / gradalldik4si!');
    }
}
