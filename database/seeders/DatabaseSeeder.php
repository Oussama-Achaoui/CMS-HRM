<?php

namespace Database\Seeders;

use App\Models\HomeSetting;
use App\Models\Role;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(LanguageSeeder::class);

        foreach (['administrator', 'author', 'employee'] as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        if (!Setting::exists()) {
            $this->call(SettingSeeder::class);
            Setting::first()->update(['title' => 'CodeUp']);
        }
        if (!HomeSetting::exists()) {
            $this->call(HomeSettingSeeder::class);
            HomeSetting::first()->update([
                'about_title' => 'Votre site et vos équipes au même endroit.',
                'about_description' => 'Publiez les contenus de votre organisation et donnez à vos équipes un espace pour gérer leurs congés et leurs documents.',
            ]);
        }
    }
}
