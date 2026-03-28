<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Contact;
use App\Models\Company;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        $userIds = User::pluck('id')->toArray();
        $contacts = Contact::pluck('id')->toArray();
        $companies = Company::pluck('id')->toArray();
        $deals = Deal::pluck('id')->toArray();
        $leads = Lead::pluck('id')->toArray();

        $activities = [];

        // Generate 300 activities over the last 90 days
        for ($i = 0; $i < 300; $i++) {
            $type = fake()->randomElement([
                'contact_created', 'contact_updated', 'company_created',
                'lead_created', 'lead_updated', 'lead_status_changed', 'lead_converted',
                'deal_created', 'deal_updated', 'deal_stage_changed',
                'task_created', 'task_completed', 'note_added',
                'user_login',
            ]);

            $activitableType = null;
            $activitableId = null;

            if (str_contains($type, 'contact') && !empty($contacts)) {
                $activitableType = Contact::class;
                $activitableId = fake()->randomElement($contacts);
            } elseif (str_contains($type, 'company') && !empty($companies)) {
                $activitableType = Company::class;
                $activitableId = fake()->randomElement($companies);
            } elseif (str_contains($type, 'deal') && !empty($deals)) {
                $activitableType = Deal::class;
                $activitableId = fake()->randomElement($deals);
            } elseif (str_contains($type, 'lead') && !empty($leads)) {
                $activitableType = Lead::class;
                $activitableId = fake()->randomElement($leads);
            }

            $createdAt = Carbon::now()->subDays(rand(0, 90))->subHours(rand(0, 23))->subMinutes(rand(0, 59));

            $activities[] = [
                'type' => $type,
                'description' => $this->generateDescription($type),
                'details' => fake()->optional(0.2)->sentence(),
                'properties' => null,
                'activitable_type' => $activitableType,
                'activitable_id' => $activitableId,
                'user_id' => fake()->randomElement($userIds),
                'ip_address' => fake()->ipv4(),
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ];
        }

        // Bulk insert for performance
        foreach (array_chunk($activities, 50) as $chunk) {
            Activity::insert($chunk);
        }

        $this->command->info('✅ 300 Activities seeded.');
    }

    private function generateDescription(string $type): string
    {
        return match ($type) {
            'contact_created' => "Contact '" . fake()->name() . "' was created",
            'contact_updated' => "Contact '" . fake()->name() . "' was updated",
            'company_created' => "Company '" . fake()->company() . "' was created",
            'lead_created' => "Lead '" . fake()->sentence(3) . "' was created",
            'lead_updated' => "Lead '" . fake()->sentence(3) . "' was updated",
            'lead_status_changed' => "Lead status changed to " . fake()->randomElement(['contacted', 'qualified', 'unqualified']),
            'lead_converted' => "Lead '" . fake()->sentence(3) . "' converted to deal",
            'deal_created' => "Deal '" . fake()->sentence(3) . "' created (" . format_currency(fake()->randomFloat(2, 5000, 200000)) . ")",
            'deal_updated' => "Deal '" . fake()->sentence(3) . "' was updated",
            'deal_stage_changed' => "Deal moved to " . fake()->randomElement(['qualification', 'proposal', 'negotiation', 'closed_won']),
            'task_created' => "Task '" . fake()->sentence(4) . "' was created",
            'task_completed' => "Task '" . fake()->sentence(4) . "' was completed",
            'note_added' => "Note added to " . fake()->randomElement(['contact', 'deal', 'lead', 'company']),
            'user_login' => "User '" . fake()->name() . "' logged in",
            default => fake()->sentence(),
        };
    }
}