<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\Company;
use App\Models\User;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $userIds = User::where('role', '!=', 'viewer')->pluck('id')->toArray();
        $companyIds = Company::pluck('id')->toArray();
        $tagIds = Tag::pluck('id')->toArray();

        // Create 150 contacts linked to companies
        $contacts = Contact::factory(150)->create([
            'company_id' => fn() => fake()->randomElement($companyIds),
            'owner_id' => fn() => fake()->randomElement($userIds),
        ]);

        // Create 30 contacts without companies
        $contactsNoCompany = Contact::factory(30)->create([
            'company_id' => null,
            'owner_id' => fn() => fake()->randomElement($userIds),
        ]);

        // Attach random tags
        foreach ($contacts->merge($contactsNoCompany) as $contact) {
            $randomTags = fake()->randomElements($tagIds, fake()->numberBetween(0, 2));
            $contact->tags()->attach($randomTags);
        }

        $this->command->info('✅ 180 Contacts seeded with tags.');
    }
}