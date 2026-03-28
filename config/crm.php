<?php

return [
    /*
    |--------------------------------------------------------------------------
    | CRM Application Settings
    |--------------------------------------------------------------------------
    */

    'name' => env('CRM_NAME', 'CRM System'),
    'version' => '1.0.0',

    /*
    |--------------------------------------------------------------------------
    | Default Values
    |--------------------------------------------------------------------------
    */

    'defaults' => [
        'currency' => env('CRM_CURRENCY', 'USD'),
        'timezone' => env('CRM_TIMEZONE', 'America/New_York'),
        'date_format' => env('CRM_DATE_FORMAT', 'M d, Y'),
        'items_per_page' => env('CRM_PER_PAGE', 15),
        'deal_view' => env('CRM_DEAL_VIEW', 'pipeline'),
        'lead_view' => env('CRM_LEAD_VIEW', 'table'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Available Options
    |--------------------------------------------------------------------------
    */

    'currencies' => [
        'USD' => ['symbol' => '$', 'name' => 'US Dollar'],
        'EUR' => ['symbol' => '€', 'name' => 'Euro'],
        'GBP' => ['symbol' => '£', 'name' => 'British Pound'],
        'INR' => ['symbol' => '₹', 'name' => 'Indian Rupee'],
        'JPY' => ['symbol' => '¥', 'name' => 'Japanese Yen'],
        'CAD' => ['symbol' => 'C$', 'name' => 'Canadian Dollar'],
        'AUD' => ['symbol' => 'A$', 'name' => 'Australian Dollar'],
    ],

    'contact_statuses' => ['active', 'inactive', 'archived'],

    'contact_sources' => [
        'website', 'referral', 'social_media', 'email',
        'phone', 'advertisement', 'trade_show', 'other',
    ],

    'lead_statuses' => [
        'new', 'contacted', 'qualified',
        'unqualified', 'converted', 'lost',
    ],

    'lead_sources' => [
        'website', 'referral', 'social_media', 'email', 'phone',
        'advertisement', 'trade_show', 'cold_call', 'other',
    ],

    'deal_stages' => [
        'prospecting' => ['label' => 'Prospecting', 'probability' => 10, 'color' => '#6366F1'],
        'qualification' => ['label' => 'Qualification', 'probability' => 25, 'color' => '#F59E0B'],
        'proposal' => ['label' => 'Proposal', 'probability' => 50, 'color' => '#3B82F6'],
        'negotiation' => ['label' => 'Negotiation', 'probability' => 75, 'color' => '#8B5CF6'],
        'closed_won' => ['label' => 'Closed Won', 'probability' => 100, 'color' => '#10B981'],
        'closed_lost' => ['label' => 'Closed Lost', 'probability' => 0, 'color' => '#EF4444'],
    ],

    'priorities' => ['low', 'medium', 'high', 'urgent'],

    'task_types' => [
        'call', 'email', 'meeting', 'follow_up',
        'task', 'deadline', 'other',
    ],

    'task_statuses' => ['pending', 'in_progress', 'completed', 'cancelled'],

    'note_types' => ['general', 'call_log', 'meeting_note', 'email_log', 'internal'],

    'company_sizes' => [
        '1-10', '11-50', '51-200',
        '201-500', '501-1000', '1000+',
    ],

    'user_roles' => [
        'admin' => 'Administrator',
        'manager' => 'Sales Manager',
        'sales_rep' => 'Sales Representative',
        'viewer' => 'Viewer',
    ],

    /*
    |--------------------------------------------------------------------------
    | Feature Flags
    |--------------------------------------------------------------------------
    */

    'features' => [
        'email_templates' => true,
        'lead_scoring' => true,
        'activity_log' => true,
        'csv_import' => true,
        'csv_export' => true,
        'reports' => true,
        'tags' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Limits
    |--------------------------------------------------------------------------
    */

    'limits' => [
        'max_import_rows' => 5000,
        'max_file_size_mb' => 10,
        'max_avatar_size_mb' => 2,
        'recent_activities' => 50,
        'dashboard_items' => 10,
        'search_results' => 20,
    ],

    /*
    |--------------------------------------------------------------------------
    | Lead Scoring Configuration
    |--------------------------------------------------------------------------
    */

    'scoring' => [
        'has_email' => 10,
        'has_phone' => 10,
        'has_company' => 10,
        'has_value' => 15,
        'high_value' => 10,
        'referral_source' => 15,
        'has_website' => 5,
        'qualified_status' => 20,
        'contacted_status' => 10,
        'per_task' => 5,
        'max_task_score' => 15,
    ],
];