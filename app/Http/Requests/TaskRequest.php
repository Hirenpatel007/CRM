<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'status' => 'nullable|in:pending,in_progress,completed,cancelled',
            'priority' => 'nullable|in:low,medium,high,urgent',
            'type' => 'nullable|in:call,email,meeting,follow_up,task,deadline,other',
            'due_date' => 'nullable|date',
            'due_time' => 'nullable|date_format:H:i',
            'reminder_minutes' => 'nullable|integer|min:0',
            'is_recurring' => 'nullable|boolean',
            'recurrence_pattern' => 'nullable|string|max:100',
            'assigned_to' => 'nullable|exists:users,id',
            'related_type' => 'nullable|in:contact,deal,lead',
            'related_id' => 'nullable|integer',
        ];
    }
}