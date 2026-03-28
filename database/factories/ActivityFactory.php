<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ActivityFactory extends Factory
{
    public function definition(): array
    {
        $types = [
            'contact_created', 'contact_updated', 'contact_deleted',
            'company_created', 'company_updated',
            'lead_created', 'lead_updated', 'lead_converted', 'lead_lost', 'lead_status_changed',
            'deal_created', 'deal_updated', 'deal_stage_changed', 'deal_won', 'deal_lost',
            'task_created', 'task_completed', 'task_updated',
            'note_added', 'user_login', 'user_logout',
        ];

        $type = fake()->randomElement($types);

        return [
            'type' => $type,
            'description' => $this->generateDescription($type),
            'details' => fake()->optional(0.3)->sentence(),
            'properties' => null,
            'activitable_type' => null,
            'activitable_id' => null,
            'user_id' => User::factory(),
            'ip_address' => fake()->ipv4(),
            'created_at' => fake()->dateTimeBetween('-60 days', 'now'),
        ];
    }

    private function generateDescription(string $type): string
    {
        return match (true) {
            str_contains($type, 'contact') => fake()->randomElement(['Contact', 'Client']) . " '" . fake()->name() . "' was " . str_replace('contact_', '', $type),
            str_contains($type, 'company') => "Company '" . fake()->company() . "' was " . str_replace('company_', '', $type),
            str_contains($type, 'lead') => "Lead '" . fake()->sentence(3) . "' was " . str_replace('lead_', '', $type),
            str_contains($type, 'deal') => "Deal '" . fake()->sentence(3) . "' was " . str_replace('deal_', '', $type),
            str_contains($type, 'task') => "Task '" . fake()->sentence(4) . "' was " . str_replace('task_', '', $type),
            str_contains($type, 'note') => "Note added to " . fake()->randomElement(['contact', 'deal', 'lead']),
            str_contains($type, 'login') => "User '" . fake()->name() . "' logged in",
            str_contains($type, 'logout') => "User '" . fake()->name() . "' logged out",
            default => fake()->sentence(),
        };
    }
}