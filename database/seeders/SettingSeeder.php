<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'company_name', 'value' => 'My CRM Company', 'group' => 'general', 'type' => 'text', 'description' => 'Company name displayed in header'],
            ['key' => 'company_logo', 'value' => null, 'group' => 'general', 'type' => 'file', 'description' => 'Company logo'],
            ['key' => 'timezone', 'value' => 'America/New_York', 'group' => 'general', 'type' => 'select', 'description' => 'Default timezone'],
            ['key' => 'date_format', 'value' => 'M d, Y', 'group' => 'general', 'type' => 'select', 'description' => 'Date display format'],
            ['key' => 'currency', 'value' => 'USD', 'group' => 'general', 'type' => 'select', 'description' => 'Default currency'],

            // Email
            ['key' => 'email_notifications', 'value' => '1', 'group' => 'email', 'type' => 'boolean', 'description' => 'Enable email notifications'],
            ['key' => 'email_from_name', 'value' => 'CRM System', 'group' => 'email', 'type' => 'text', 'description' => 'From name for emails'],
            ['key' => 'email_from_address', 'value' => 'noreply@crm.com', 'group' => 'email', 'type' => 'text', 'description' => 'From email address'],

            // Deals
            ['key' => 'default_currency', 'value' => 'USD', 'group' => 'deals', 'type' => 'select', 'description' => 'Default deal currency'],
            ['key' => 'deal_rot_days', 'value' => '30', 'group' => 'deals', 'type' => 'number', 'description' => 'Days before a deal is considered stale'],

            // Leads
            ['key' => 'auto_assign_leads', 'value' => '0', 'group' => 'leads', 'type' => 'boolean', 'description' => 'Auto-assign new leads'],
            ['key' => 'lead_score_threshold', 'value' => '70', 'group' => 'leads', 'type' => 'number', 'description' => 'Score threshold for hot leads'],

            // Display
            ['key' => 'items_per_page', 'value' => '15', 'group' => 'display', 'type' => 'number', 'description' => 'Default items per page'],
            ['key' => 'default_deal_view', 'value' => 'pipeline', 'group' => 'display', 'type' => 'select', 'description' => 'Default deals view mode'],
            ['key' => 'default_lead_view', 'value' => 'table', 'group' => 'display', 'type' => 'select', 'description' => 'Default leads view mode'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }

        $this->command->info('✅ Settings seeded.');
    }
}