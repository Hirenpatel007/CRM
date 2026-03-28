<?php

use App\Models\Setting;

if (!function_exists('crm_setting')) {
    function crm_setting($key, $default = null)
    {
        static $settings;

        if (is_null($settings)) {
            $settings = Setting::pluck('value', 'key')->toArray();
        }

        return $settings[$key] ?? $default;
    }
}

if (!function_exists('format_currency')) {
    function format_currency($amount, $currency = 'USD')
    {
        $symbols = [
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'INR' => '₹',
            'JPY' => '¥',
        ];

        $symbol = $symbols[$currency] ?? $currency . ' ';
        return $symbol . number_format($amount, 2);
    }
}

if (!function_exists('get_initials')) {
    function get_initials($name)
    {
        $words = explode(' ', trim($name));
        $initials = '';

        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper($word[0]);
            }
        }

        return substr($initials, 0, 2);
    }
}

if (!function_exists('get_stage_color')) {
    function get_stage_color($stage)
    {
        return match ($stage) {
            'prospecting' => '#6366F1',
            'qualification' => '#F59E0B',
            'proposal' => '#3B82F6',
            'negotiation' => '#8B5CF6',
            'closed_won' => '#10B981',
            'closed_lost' => '#EF4444',
            default => '#6B7280',
        };
    }
}

if (!function_exists('get_priority_color')) {
    function get_priority_color($priority)
    {
        return match ($priority) {
            'low' => '#10B981',
            'medium' => '#F59E0B',
            'high' => '#F97316',
            'urgent' => '#EF4444',
            default => '#6B7280',
        };
    }
}

if (!function_exists('get_status_color')) {
    function get_status_color($status)
    {
        return match ($status) {
            'active', 'completed', 'qualified', 'closed_won', 'converted' => '#10B981',
            'inactive', 'cancelled', 'unqualified', 'closed_lost', 'lost' => '#EF4444',
            'pending', 'new' => '#F59E0B',
            'in_progress', 'contacted' => '#3B82F6',
            'archived' => '#6B7280',
            default => '#6B7280',
        };
    }
}

if (!function_exists('log_activity')) {
    function log_activity($type, $description, $model = null, $properties = null)
    {
        \App\Models\Activity::create([
            'type' => $type,
            'description' => $description,
            'activitable_type' => $model ? get_class($model) : null,
            'activitable_id' => $model ? $model->id : null,
            'properties' => $properties,
            'user_id' => auth()->id(),
            'ip_address' => request()->ip(),
        ]);
    }
}