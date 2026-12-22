<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestAccountsSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'customer@zaayka.pk'],
            [
                'full_name' => 'Test Customer',
                'phone' => '0300-1112233',
                'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
                'address' => 'House 12, Block C, Gulberg III, Lahore',
                'location_note' => 'Near Liberty Market',
            ]
        );

        Admin::updateOrCreate(
            ['username' => 'manager'],
            [
                'full_name' => 'Kitchen Manager',
                'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
                'role' => 'manager',
            ]
        );
    }
}
