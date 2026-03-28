<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NoteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->optional(0.7)->sentence(4),
            'body' => fake()->paragraphs(fake()->numberBetween(1, 4), true),
            'type' => fake()->randomElement(['general', 'call_log', 'meeting_note', 'email_log', 'internal']),
            'is_pinned' => fake()->boolean(15),
            'noteable_type' => null,
            'noteable_id' => null,
            'created_by' => User::factory(),
        ];
    }

    public function callLog(): static
    {
        return $this->state(fn(array $attributes) => [
            'type' => 'call_log',
            'title' => 'Call Log - ' . fake()->dateTimeThisMonth()->format('M d, Y'),
        ]);
    }

    public function meetingNote(): static
    {
        return $this->state(fn(array $attributes) => [
            'type' => 'meeting_note',
            'title' => 'Meeting Notes - ' . fake()->dateTimeThisMonth()->format('M d, Y'),
        ]);
    }

    public function pinned(): static
    {
        return $this->state(fn(array $attributes) => ['is_pinned' => true]);
    }
}