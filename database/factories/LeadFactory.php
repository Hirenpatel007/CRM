<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LeadFactory extends Factory
{
    public function definition(): array
    {
        $status = fake()->randomElement(['new', 'new', 'contacted', 'contacted', 'qualified', 'unqualified', 'converted', 'lost']);

        return [
            'title' => fake()->randomElement([
                    'Interest in ', 'Inquiry about ', 'Request for ', 'Demo of ', 'Evaluation of ',
                ]) . fake()->randomElement([
                    'Enterprise Plan', 'Premium Package', 'Custom Solution', 'API Integration',
                    'Cloud Migration', 'Consulting Services', 'Annual License', 'Team Package',
                ]),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'company_name' => fake()->company(),
            'job_title' => fake()->jobTitle(),
            'website' => fake()->optional(0.5)->url(),
            'address' => fake()->optional(0.4)->streetAddress(),
            'city' => fake()->city(),
            'state' => fake()->optional(0.6)->state(),
            'country' => fake()->randomElement(['United States', 'United Kingdom', 'Canada', 'Australia', 'Germany', 'India', 'France']),
            'zip_code' => fake()->optional(0.5)->postcode(),
            'status' => $status,
            'source' => fake()->randomElement(['website', 'referral', 'social_media', 'email', 'phone', 'advertisement', 'trade_show', 'cold_call', 'other']),
            'priority' => fake()->randomElement(['low', 'medium', 'medium', 'high', 'urgent']),
            'estimated_value' => fake()->randomFloat(2, 1000, 500000),
            'score' => fake()->numberBetween(0, 100),
            'description' => fake()->optional(0.6)->paragraph(2),
            'notes' => fake()->optional(0.3)->paragraph(),
            'expected_close_date' => fake()->dateTimeBetween('now', '+6 months'),
            'contact_id' => null,
            'company_id' => null,
            'assigned_to' => User::factory(),
            'created_by' => User::factory(),
            'converted_at' => $status === 'converted' ? fake()->dateTimeBetween('-3 months', 'now') : null,
        ];
    }

    public function newLead(): static
    {
        return $this->state(fn(array $attributes) => ['status' => 'new', 'converted_at' => null]);
    }

    public function qualified(): static
    {
        return $this->state(fn(array $attributes) => ['status' => 'qualified', 'score' => fake()->numberBetween(70, 100)]);
    }

    public function converted(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'converted',
            'converted_at' => fake()->dateTimeBetween('-3 months', 'now'),
        ]);
    }
}