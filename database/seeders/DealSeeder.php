<?php

namespace Database\Seeders;

use App\Models\Deal;
use App\Models\Contact;
use App\Models\Company;
use App\Models\User;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class DealSeeder extends Seeder
{
    public function run(): void
    {
        $userIds = User::where('role', '!=', 'viewer')->pluck('id')->toArray();
        $companyIds = Company::pluck('id')->toArray();
        $contactIds = Contact::pluck('id')->toArray();
        $tagIds = Tag::pluck('id')->toArray();

        // Create 80 deals across all stages
        $deals = Deal::factory(80)->create([
            'assigned_to' => fn() => fake()->randomElement($userIds),
            'created_by' => fn() => fake()->randomElement($userIds),
            'company_id' => fn() => fake()->randomElement($companyIds),
            'contact_id' => fn() => fake()->randomElement($contactIds),
        ]);

        // Attach random tags
        foreach ($deals as $deal) {
            $randomTags = fake()->randomElements($tagIds, fake()->numberBetween(0, 2));
            $deal->tags()->attach($randomTags);
        }

        // Additional won deals for revenue data
        Deal::factory(20)->won()->create([
            'assigned_to' => fn() => fake()->randomElement($userIds),
            'created_by' => fn() => fake()->randomElement($userIds),
            'company_id' => fn() => fake()->randomElement($companyIds),
            'contact_id' => fn() => fake()->randomElement($contactIds),
        ]);

        // Additional high-value deals
        Deal::factory(5)->highValue()->won()->create([
            'assigned_to' => fn() => fake()->randomElement($userIds),
            'created_by' => fn() => fake()->randomElement($userIds),
            'company_id' => fn() => fake()->randomElement($companyIds),
            'contact_id' => fn() => fake()->randomElement($contactIds),
        ]);

        $this->command->info('✅ 105 Deals seeded (including won/high-value).');
    }
}