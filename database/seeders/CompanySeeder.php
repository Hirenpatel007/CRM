<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $userIds = User::where('role', '!=', 'viewer')->pluck('id')->toArray();
        $tagIds = Tag::pluck('id')->toArray();

        // Create 40 companies
        $companies = Company::factory(40)->create([
            'owner_id' => fn() => fake()->randomElement($userIds),
        ]);

        // Attach random tags
        foreach ($companies as $company) {
            $randomTags = fake()->randomElements($tagIds, fake()->numberBetween(0, 3));
            $company->tags()->attach($randomTags);
        }

        $this->command->info('✅ 40 Companies seeded with tags.');
    }
}