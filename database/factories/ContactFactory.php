<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContactFactory extends Factory
{
    public function definition(): array
    {
        $gender = fake()->randomElement(['male', 'female']);

        return [
            'first_name' => fake()->firstName($gender),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'mobile' => fake()->optional(0.6)->phoneNumber(),
            'job_title' => fake()->jobTitle(),
            'department' => fake()->randomElement(['Sales', 'Marketing', 'Engineering', 'HR', 'Finance', 'Operations', 'IT', 'Management']),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'state' => fake()->state(),
            'country' => fake()->randomElement(['United States', 'United Kingdom', 'Canada', 'Australia', 'Germany', 'India']),
            'zip_code' => fake()->postcode(),
            'date_of_birth' => fake()->optional(0.4)->dateTimeBetween('-60 years', '-20 years'),
            'gender' => $gender,
            'linkedin' => fake()->optional(0.5)->url(),
            'twitter' => fake()->optional(0.3)->userName(),
            'facebook' => fake()->optional(0.2)->url(),
            'status' => fake()->randomElement(['active', 'active', 'active', 'inactive', 'archived']),
            'source' => fake()->randomElement(['website', 'referral', 'social_media', 'email', 'phone', 'advertisement', 'trade_show', 'other']),
            'notes' => fake()->optional(0.3)->paragraph(),
            'company_id' => Company::factory(),
            'owner_id' => User::factory(),
        ];
    }

    public function active(): static
    {
        return $this->state(fn(array $attributes) => ['status' => 'active']);
    }

    public function withCompany(int $companyId): static
    {
        return $this->state(fn(array $attributes) => ['company_id' => $companyId]);
    }
}