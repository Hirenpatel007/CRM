<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Activity::with(['user', 'activitable']);

        if ($search = $request->get('search')) {
            $query->where('description', 'like', "%{$search}%");
        }
        if ($type = $request->get('type')) {
            $query->byType($type);
        }
        if ($userId = $request->get('user_id')) {
            $query->byUser($userId);
        }
        if ($request->get('today') === '1') {
            $query->today();
        }
        if ($request->get('this_week') === '1') {
            $query->thisWeek();
        }
        if ($dateFrom = $request->get('date_from')) {
            $query->where('created_at', '>=', $dateFrom);
        }
        if ($dateTo = $request->get('date_to')) {
            $query->where('created_at', '<=', $dateTo . ' 23:59:59');
        }

        $activities = $query->latest()->paginate(30)->withQueryString();
        $users = User::active()->orderBy('name')->pluck('name', 'id');

        $activityTypes = Activity::distinct()->pluck('type')->sort();

        return view('activities.index', compact('activities', 'users', 'activityTypes'));
    }

    /**
     * Get recent activities feed (AJAX)
     */
    public function feed(Request $request)
    {
        $limit = $request->get('limit', 20);
        $after = $request->get('after');

        $query = Activity::with(['user'])
            ->latest()
            ->limit($limit);

        if ($after) {
            $query->where('id', '>', $after);
        }

        $activities = $query->get()->map(fn($a) => [
            'id' => $a->id,
            'type' => $a->type,
            'description' => $a->description,
            'type_icon' => $a->type_icon,
            'type_color' => $a->type_color,
            'time_ago' => $a->time_ago,
            'user' => $a->user ? [
                'name' => $a->user->name,
                'avatar_url' => $a->user->avatar_url,
                'initials' => $a->user->initials,
            ] : null,
            'created_at' => $a->created_at->toISOString(),
        ]);

        return response()->json(['activities' => $activities]);
    }

    /**
     * Get timeline for a specific model (AJAX)
     */
    public function timeline(Request $request)
    {
        $request->validate([
            'model_type' => 'required|in:contact,company,deal,lead',
            'model_id' => 'required|integer',
        ]);

        $typeMap = [
            'contact' => \App\Models\Contact::class,
            'company' => \App\Models\Company::class,
            'deal' => \App\Models\Deal::class,
            'lead' => \App\Models\Lead::class,
        ];

        $activities = Activity::with('user')
            ->where('activitable_type', $typeMap[$request->model_type])
            ->where('activitable_id', $request->model_id)
            ->latest()
            ->limit(50)
            ->get();

        return response()->json(['activities' => $activities]);
    }
}