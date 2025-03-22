<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class WebsiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'super admin',
            'email' => 'vip-smtplus@smtplus.com',
            'password' => Hash::make('h&p(V%B_i')
        ]);

        $admin->assignRole(Role::SUPER_ADMIN);
    }
}
