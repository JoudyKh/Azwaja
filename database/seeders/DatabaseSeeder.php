<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\DropdownListItem;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
//            RoleSeeder::class,
//            AdminSeeder::class,
//            DropdownListSeeder::class,
//            DropdownListItemSeeder::class,
            AppInfoSeeder::class,
        ]);
    }
}
