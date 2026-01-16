<?php

namespace Database\Seeders;

use App\Constants\Constants;
use App\Constants\DropdownConstants;
use App\Models\DropdownList;
use App\Models\DropdownListItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DropdownListItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /**@fetch dropdown items example */
        $countriesDropdownList = DropdownList::where('name', DropdownConstants::COUNTRIES)->first();

        $options = [
            [
                'id' => 1,
                'name' => [
                    'ar' => 'سوريا',
                    'en' => 'syria',
                ],
                'type' => DropdownConstants::DROPDOWN_ITEM_ALL_TYPE,
                'parent_item_id' => NULL,
                'dropdown_list_id' => $countriesDropdownList->id,
            ],
            [
                'id' => 2,
                'name' => [
                    'ar' => 'العراق',
                    'en' => 'iraq',
                ],
                'type' => DropdownConstants::DROPDOWN_ITEM_ALL_TYPE,
                'parent_item_id' => NULL,
                'dropdown_list_id' => $countriesDropdownList->id,
            ],
        ];
        foreach ($options as $option)
            DropdownListItem::create($option);

        /**@fetch dropdown sub items example */
        $citiesDropdownList = DropdownList::where('name', DropdownConstants::CITIES)->first();
        $options = [
            [
                'name' => [
                    'ar' => 'دمشق',
                    'en' => 'damascus',
                ],
                'type' => DropdownConstants::DROPDOWN_ITEM_ALL_TYPE,
                'parent_item_id' => '1',
                'dropdown_list_id' => $citiesDropdownList->id,
            ],
            [
                'name' => [
                    'ar' => 'حماة',
                    'en' => 'hamah',
                ],
                'type' => DropdownConstants::DROPDOWN_ITEM_ALL_TYPE,
                'parent_item_id' => '1',
                'dropdown_list_id' => $citiesDropdownList->id,
            ],

        ];
        foreach ($options as $option)
            DropdownListItem::create($option);

        foreach (DropdownConstants::DROPDOWN_LISTS_NAMES as $key => $name) {
            $itemsCounter = 1;
            if (in_array($name, [DropdownConstants::CITIES, DropdownConstants::COUNTRIES,DropdownConstants::JOBS]))
                continue;

            $dropdownList = DropdownList::where('name', $name)->first();
            $options = [
                [
                    'name' => [
                        'ar' => $dropdownList->getTranslation('display', 'ar') . " - العنصر " . $itemsCounter,
                        'en' => $dropdownList->getTranslation('display', 'en') . " item - $itemsCounter",
                    ],
                    'type' => DropdownConstants::DROPDOWN_ITEM_ALL_TYPE,
                    'parent_item_id' => NULL,
                    'dropdown_list_id' => $dropdownList->id,
                ],
                [
                    'name' => [
                        'ar' => $dropdownList->getTranslation('display', 'ar') . " - العنصر " . $itemsCounter++,
                        'en' => $dropdownList->getTranslation('display', 'en') . " item - $itemsCounter",
                    ],
                    'type' => DropdownConstants::DROPDOWN_ITEM_ALL_TYPE,
                    'parent_item_id' => NULL,
                    'dropdown_list_id' => $dropdownList->id,
                ],
                [
                    'name' => [
                        'ar' => $dropdownList->getTranslation('display', 'ar') . " - العنصر ".$itemsCounter++,
                        'en' => $dropdownList->getTranslation('display', 'en') . " item - $itemsCounter",
                    ],
                    'type' => DropdownConstants::DROPDOWN_ITEM_MALE_TYPE,
                    'parent_item_id' => NULL,
                    'dropdown_list_id' => $dropdownList->id,
                ], [
                    'name' => [
                        'ar' => $dropdownList->getTranslation('display', 'ar') . " - العنصر ".$itemsCounter++,
                        'en' => $dropdownList->getTranslation('display', 'en') . " item - $itemsCounter",
                    ],
                    'type' => DropdownConstants::DROPDOWN_ITEM_FEMALE_TYPE,
                    'parent_item_id' => NULL,
                    'dropdown_list_id' => $dropdownList->id,
                ],

            ];
            foreach ($options as $option)
                DropdownListItem::create($option);
        }


    }
}
