<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class OwnerSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'owner@rmclean.com'],
            [
                'name' => 'Owner RM CLEAN',
                'password' => 'Suksesselalu22',
                'role' => 'owner',
                'phone' => '082141305112',
                'address' => 'RM CLEAN',
                'is_active' => true,
            ]
        );
    }
}