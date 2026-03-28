<?php

namespace Database\Seeders;

use App\Models\Note;
use App\Models\Contact;
use App\Models\Company;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Database\Seeder;

class NoteSeeder extends Seeder
{
    public function run(): void
    {
        $userIds = User::where('role', '!=', 'viewer')->pluck('id')->toArray();
        $contactIds = Contact::pluck('id')->toArray();
        $companyIds = Company::pluck('id')->toArray();
        $dealIds = Deal::pluck('id')->toArray();
        $leadIds = Lead::pluck('id')->toArray();

        // Notes on contacts
        Note::factory(60)->create([
            'created_by' => fn() => fake()->randomElement($userIds),
            'noteable_type' => Contact::class,
            'noteable_id' => fn() => fake()->randomElement($contactIds),
        ]);

        // Notes on companies
        Note::factory(30)->create([
            'created_by' => fn() => fake()->randomElement($userIds),
            'noteable_type' => Company::class,
            'noteable_id' => fn() => fake()->randomElement($companyIds),
        ]);

        // Notes on deals
        Note::factory(40)->create([
            'created_by' => fn() => fake()->randomElement($userIds),
            'noteable_type' => Deal::class,
            'noteable_id' => fn() => fake()->randomElement($dealIds),
        ]);

        // Notes on leads
        Note::factory(30)->create([
            'created_by' => fn() => fake()->randomElement($userIds),
            'noteable_type' => Lead::class,
            'noteable_id' => fn() => fake()->randomElement($leadIds),
        ]);

        // Standalone notes
        Note::factory(15)->create([
            'created_by' => fn() => fake()->randomElement($userIds),
        ]);

        $this->command->info('✅ 175 Notes seeded across all entities.');
    }
}