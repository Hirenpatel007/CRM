<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            SettingSeeder::class,
            TagSeeder::class,
            CompanySeeder::class,
            ContactSeeder::class,
            LeadSeeder::class,
            DealSeeder::class,
            TaskSeeder::class,
            NoteSeeder::class,
            ActivitySeeder::class,
            EmailTemplateSeeder::class,
        ]);
    }
}