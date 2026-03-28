<?php

namespace Database\Factories;

use App\Models\Contact;
use App\Models\Company;
use App\Models\Lead;
use App\Models\User;
use App\Models\Deal;
use Illuminate\Database\Eloquent\Factories\Factory;

class DealFactory extends Factory
{
    public function definition(): array
    {
        $stage = fake()->randomElement([
            'prospecting', 'prospecting',
            'qualification', 'qualification',
            'proposal', 'proposal',
            'negotiation',
            'closed_won', 'closed_won',
            'closed_lost',
        ]);

        $probability = Deal::STAGE_PROBABILITY[$stage] ?? 50;
        $value = fake()->randomFloat(2, 5000, 500000);

        return [
            'title' => fake()->randomElement([
                    'Deal: ', 'Contract: ', 'Project: ', 'Proposal: ', 'Agreement: ',
                ]) . fake()->randomElement([
                    'Enterprise License', 'Annual Subscription', 'Consulting Engagement',
                    'Custom Development', 'Cloud Infrastructure', 'Support Contract',
                    'Training Program', 'Integration Project', 'Data Migration',
                    'Security Audit', 'Platform Upgrade', 'Managed Services',
                ]),
            'value' => $value,
            'currency' => 'USD',
            'stage' => $stage,
            'priority' => fake()->randomElement(['low', 'medium', 'medium', 'high', 'urgent']),
            'probability' => $probability,
            'expected_close_date' => fake()->dateTimeBetween('-1 month', '+6 months'),
            'actual_close_date' => in_array($stage, ['closed_won', 'closed_lost'])
                ? fake()->dateTimeBetween('-6 months', 'now')
                : null,
            'description' => fake()->optional(0.6)->paragraph(2),
            'notes' => fake()->optional(0.3)->paragraph(),
            'contact_id' => Contact::factory(),
            'company_id' => Company::factory(),
            'lead_id' => null,
            'assigned_to' => User::factory(),
            'created_by' => User::factory(),
        ];
    }

    public function prospecting(): static
    {
        return $this->state(fn(array $attributes) => [
            'stage' => 'prospecting',
            'probability' => 10,
            'actual_close_date' => null,
        ]);
    }

    public function negotiation(): static
    {
        return $this->state(fn(array $attributes) => [
            'stage' => 'negotiation',
            'probability' => 75,
            'actual_close_date' => null,
        ]);
    }

    public function won(): static
    {
        return $this->state(fn(array $attributes) => [
            'stage' => 'closed_won',
            'probability' => 100,
            'actual_close_date' => fake()->dateTimeBetween('-6 months', 'now'),
        ]);
    }

    public function lost(): static
    {
        return $this->state(fn(array $attributes) => [
            'stage' => 'closed_lost',
            'probability' => 0,
            'actual_close_date' => fake()->dateTimeBetween('-6 months', 'now'),
        ]);
    }

    public function highValue(): static
    {
        return $this->state(fn(array $attributes) => [
            'value' => fake()->randomFloat(2, 100000, 1000000),
        ]);
    }
}