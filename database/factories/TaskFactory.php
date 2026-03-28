<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        $status = fake()->randomElement(['pending', 'pending', 'in_progress', 'completed', 'cancelled']);
        $dueDate = fake()->dateTimeBetween('-7 days', '+30 days');

        return [
            'title' => fake()->randomElement([
                'Follow up with ', 'Call ', 'Email ', 'Schedule meeting with ',
                'Send proposal to ', 'Review contract for ', 'Prepare report for ',
                'Send invoice to ', 'Check in with ', 'Demo for ',
            ]) . fake()->name(),
            'description' => fake()->optional(0.6)->paragraph(),
            'status' => $status,
            'priority' => fake()->randomElement(['low', 'medium', 'medium', 'high', 'urgent']),
            'type' => fake()->randomElement(['call', 'email', 'meeting', 'follow_up', 'task', 'deadline', 'other']),
            'due_date' => $dueDate,
            'due_time' => fake()->optional(0.7)->time('H:i'),
            'completed_at' => $status === 'completed' ? fake()->dateTimeBetween('-14 days', 'now') : null,
            'reminder_minutes' => fake()->optional(0.4)->randomElement([15, 30, 60, 120, 1440]),
            'is_recurring' => fake()->boolean(10),
            'recurrence_pattern' => null,
            'taskable_type' => null,
            'taskable_id' => null,
            'assigned_to' => User::factory(),
            'created_by' => User::factory(),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn(array $attributes) => ['status' => 'pending', 'completed_at' => null]);
    }

    public function completed(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'completed',
            'completed_at' => fake()->dateTimeBetween('-14 days', 'now'),
        ]);
    }

    public function overdue(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'pending',
            'due_date' => fake()->dateTimeBetween('-14 days', '-1 day'),
            'completed_at' => null,
        ]);
    }

    public function dueToday(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'pending',
            'due_date' => today(),
            'completed_at' => null,
        ]);
    }
}