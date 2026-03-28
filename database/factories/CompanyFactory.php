<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CompanyFactory extends Factory
{
    public function definition(): array
    {
        $industries = [
            'Technology', 'Healthcare', 'Finance', 'Education', 'Retail',
            'Manufacturing', 'Real Estate', 'Consulting', 'Media', 'Energy',
            'Telecommunications', 'Automotive', 'Food & Beverage', 'Travel',
            'Legal', 'Insurance', 'Construction', 'Agriculture', 'Logistics',
            'Entertainment', 'Pharmaceutical', 'E-commerce', 'SaaS',
        ];

        return [
            'name' => fake()->company(),
            'email' => fake()->unique()->companyEmail(),
            'phone' => fake()->phoneNumber(),
            'website' => fake()->url(),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'state' => fake()->state(),
            'country' => fake()->randomElement(['United States', 'United Kingdom', 'Canada', 'Australia', 'Germany', 'France', 'India', 'Japan']),
            'zip_code' => fake()->postcode(),
            'industry' => fake()->randomElement($industries),
            'company_size' => fake()->randomElement(['1-10', '11-50', '51-200', '201-500', '501-1000', '1000+']),
            'annual_revenue' => fake()->randomFloat(2, 50000, 50000000),
            'description' => fake()->paragraph(3),
            'owner_id' => User::factory(),
        ];
    }
}