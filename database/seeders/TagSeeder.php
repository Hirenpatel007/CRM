<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            ['name' => 'VIP', 'color' => '#EF4444'],
            ['name' => 'Hot Lead', 'color' => '#F97316'],
            ['name' => 'Enterprise', 'color' => '#8B5CF6'],
            ['name' => 'SMB', 'color' => '#3B82F6'],
            ['name' => 'Partner', 'color' => '#10B981'],
            ['name' => 'Referral', 'color' => '#06B6D4'],
            ['name' => 'Follow Up', 'color' => '#F59E0B'],
            ['name' => 'Priority', 'color' => '#EC4899'],
            ['name' => 'New Client', 'color' => '#14B8A6'],
            ['name' => 'Returning', 'color' => '#6366F1'],
            ['name' => 'Inactive', 'color' => '#6B7280'],
            ['name' => 'International', 'color' => '#0EA5E9'],
        ];

        foreach ($tags as $tag) {
            Tag::create($tag);
        }

        $this->command->info('✅ Tags seeded.');
    }
}