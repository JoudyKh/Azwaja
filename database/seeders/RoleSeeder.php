<?php

namespace Database\Seeders;

use App\Constants\Constants;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Role::create(
            [
                'name' => Constants::SUPER_ADMIN_ROLE,
            ]
        );
        Role::create(
            [
                'name' => Constants::ADMIN_ROLE,
            ]
        );
        Role::create(
            [
                'name' => Constants::USER_ROLE,
            ]
        );
    }
}
