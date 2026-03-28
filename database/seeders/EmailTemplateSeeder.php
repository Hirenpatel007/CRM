<?php

namespace Database\Seeders;

use App\Models\EmailTemplate;
use App\Models\User;
use Illuminate\Database\Seeder;

class EmailTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('role', 'admin')->first()->id;

        $templates = [
            [
                'name' => 'Welcome Email',
                'subject' => 'Welcome to {{company_name}}!',
                'body' => '<h2>Welcome, {{first_name}}!</h2>
<p>Thank you for your interest in our services. We are excited to have you on board.</p>
<p>Our team will be in touch shortly to discuss how we can help you achieve your goals.</p>
<p>Best regards,<br>{{sender_name}}<br>{{company_name}}</p>',
                'category' => 'welcome',
                'is_active' => true,
                'created_by' => $adminId,
            ],
            [
                'name' => 'Follow Up - After Demo',
                'subject' => 'Following up on our demo - {{company_name}}',
                'body' => '<h2>Hi {{first_name}},</h2>
<p>Thank you for taking the time to see our demo yesterday. I hope it gave you a good understanding of how our solution can help {{contact_company}}.</p>
<p>I wanted to follow up and see if you have any questions or if there is anything else you would like to discuss.</p>
<p>Would you be available for a quick call this week?</p>
<p>Best regards,<br>{{sender_name}}</p>',
                'category' => 'follow_up',
                'is_active' => true,
                'created_by' => $adminId,
            ],
            [
                'name' => 'Proposal Submission',
                'subject' => 'Proposal: {{deal_title}} - {{company_name}}',
                'body' => '<h2>Dear {{first_name}},</h2>
<p>Please find attached our proposal for {{deal_title}}.</p>
<p>We have carefully considered your requirements and believe our solution is the best fit for {{contact_company}}.</p>
<p><strong>Proposal Summary:</strong></p>
<ul>
<li>Solution: {{deal_title}}</li>
<li>Investment: {{deal_value}}</li>
<li>Timeline: As discussed</li>
</ul>
<p>Please do not hesitate to reach out if you have any questions.</p>
<p>Best regards,<br>{{sender_name}}<br>{{company_name}}</p>',
                'category' => 'sales',
                'is_active' => true,
                'created_by' => $adminId,
            ],
            [
                'name' => 'Thank You - Deal Closed',
                'subject' => 'Thank you for choosing {{company_name}}!',
                'body' => '<h2>Dear {{first_name}},</h2>
<p>Thank you for choosing {{company_name}}! We are thrilled to partner with {{contact_company}}.</p>
<p>Our onboarding team will reach out within the next 24 hours to get you started.</p>
<p>Welcome aboard!</p>
<p>Best regards,<br>{{sender_name}}<br>{{company_name}}</p>',
                'category' => 'sales',
                'is_active' => true,
                'created_by' => $adminId,
            ],
            [
                'name' => 'Meeting Reminder',
                'subject' => 'Reminder: Meeting Tomorrow',
                'body' => '<h2>Hi {{first_name}},</h2>
<p>Just a friendly reminder about our meeting scheduled for tomorrow.</p>
<p>Looking forward to speaking with you.</p>
<p>Best regards,<br>{{sender_name}}</p>',
                'category' => 'notification',
                'is_active' => true,
                'created_by' => $adminId,
            ],
            [
                'name' => 'Check-in Email',
                'subject' => 'Checking in - {{company_name}}',
                'body' => '<h2>Hi {{first_name}},</h2>
<p>I wanted to check in and see how things are going. It has been a while since we last connected.</p>
<p>Is there anything we can help with? I would love to schedule a quick catch-up call.</p>
<p>Best regards,<br>{{sender_name}}<br>{{company_name}}</p>',
                'category' => 'follow_up',
                'is_active' => true,
                'created_by' => $adminId,
            ],
        ];

        foreach ($templates as $template) {
            EmailTemplate::create($template);
        }

        $this->command->info('✅ 6 Email templates seeded.');
    }
}