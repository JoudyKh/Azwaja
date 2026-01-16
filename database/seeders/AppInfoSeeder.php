<?php

namespace Database\Seeders;

use App\Constants\Constants;
use App\Models\AppInfo;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AppInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $linksKeys = ['twitter', 'facebook', 'instagram', 'youtube', 'app_store_url', 'google_play_url','privacy_policy_en','privacy_policy_ar','about_us_ar','about_us_en','free_messages_count'];
        foreach ($linksKeys as $linksKey) {
            AppInfo::create([
                'key' => $linksKey,
                'value' => 'https://google.com',
            ]);
        }
    }
}
