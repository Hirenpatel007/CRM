<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $userIds = User::where('role', '!=', 'viewer')->pluck('id')->toArray();
        $contactIds = Contact::pluck('id')->toArray();
        $dealIds = Deal::pluck('id')->toArray();
        $leadIds = Lead::pluck('id')->toArray();

        // General tasks
        Task::factory(40)->create([
            'assigned_to' => fn() => fake()->randomElement($userIds),
            'created_by' => fn() => fake()->randomElement($userIds),
        ]);

        // Tasks linked to contacts
        Task::factory(25)->create([
            'assigned_to' => fn() => fake()->randomElement($userIds),
            'created_by' => fn() => fake()->randomElement($userIds),
            'taskable_type' => Contact::class,
            'taskable_id' => fn() => fake()->randomElement($contactIds),
        ]);

        // Tasks linked to deals
        Task::factory(25)->create([
            'assigned_to' => fn() => fake()->randomElement($userIds),
            'created_by' => fn() => fake()->randomElement($userIds),
            'taskable_type' => Deal::class,
            'taskable_id' => fn() => fake()->randomElement($dealIds),
        ]);

        // Tasks linked to leads
        Task::factory(15)->create([
            'assigned_to' => fn() => fake()->randomElement($userIds),
            'created_by' => fn() => fake()->randomElement($userIds),
            'taskable_type' => Lead::class,
            'taskable_id' => fn() => fake()->randomElement($leadIds),
        ]);

        // Overdue tasks
        Task::factory(10)->overdue()->create([
            'assigned_to' => fn() => fake()->randomElement($userIds),
            'created_by' => fn() => fake()->randomElement($userIds),
        ]);

        // Due today
        Task::factory(5)->dueToday()->create([
            'assigned_to' => fn() => fake()->randomElement($userIds),
            'created_by' => fn() => fake()->randomElement($userIds),
        ]);

        $this->command->info('✅ 120 Tasks seeded (various statuses & relations).');
    }
}