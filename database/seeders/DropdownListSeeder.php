<?php

namespace Database\Seeders;

use App\Constants\DropdownConstants;
use App\Models\DropdownList;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DropdownListSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dropdownListsNames = DropdownConstants::DROPDOWN_LISTS_NAMES;
        foreach ($dropdownListsNames as $dropdownListsName) {
            DropdownList::create([
                'name' => $dropdownListsName,
                'display' => [
                    'en' => 'en ' . $dropdownListsName,
                    'ar' => 'ar ' . $dropdownListsName,
                ],
            ]);
        }
    }
}
