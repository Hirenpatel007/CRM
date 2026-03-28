<?php

namespace Database\Seeders;

use App\Models\Lead;
use App\Models\Contact;
use App\Models\Company;
use App\Models\User;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class LeadSeeder extends Seeder
{
    public function run(): void
    {
        $userIds = User::where('role', '!=', 'viewer')->pluck('id')->toArray();
        $companyIds = Company::pluck('id')->toArray();
        $contactIds = Contact::pluck('id')->toArray();
        $tagIds = Tag::pluck('id')->toArray();

        // Create 100 leads
        $leads = Lead::factory(100)->create([
            'assigned_to' => fn() => fake()->randomElement($userIds),
            'created_by' => fn() => fake()->randomElement($userIds),
            'company_id' => fn() => fake()->optional(0.4)->randomElement($companyIds),
            'contact_id' => fn() => fake()->optional(0.3)->randomElement($contactIds),
        ]);

        // Attach random tags
        foreach ($leads as $lead) {
            $randomTags = fake()->randomElements($tagIds, fake()->numberBetween(0, 2));
            $lead->tags()->attach($randomTags);
        }

        $this->command->info('✅ 100 Leads seeded with tags.');
    }
}