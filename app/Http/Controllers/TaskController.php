<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\Lead;
use App\Http\Requests\TaskRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Task::with(['assignee', 'creator', 'taskable']);

        if ($search = $request->get('search')) {
            $query->search($search);
        }
        if ($status = $request->get('status')) {
            $query->byStatus($status);
        }
        if ($priority = $request->get('priority')) {
            $query->byPriority($priority);
        }
        if ($type = $request->get('type')) {
            $query->byType($type);
        }
        if ($assignee = $request->get('assigned_to')) {
            $query->byAssignee($assignee);
        }
        if ($request->get('overdue') === '1') {
            $query->overdue();
        }
        if ($request->get('due_today') === '1') {
            $query->dueToday();
        }
        if ($request->get('due_this_week') === '1') {
            $query->dueThisWeek();
        }
        if ($request->get('my_tasks') === '1') {
            $query->byAssignee(auth()->id());
        }

        $sortBy = $request->get('sort_by', 'due_date');
        $sortOrder = $request->get('sort_order', 'asc');
        $allowedSorts = ['title', 'status', 'priority', 'type', 'due_date', 'created_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $viewMode = $request->get('view', 'list');
        $perPage = $request->get('per_page', 20);

        if ($viewMode === 'calendar') {
            $tasks = $query->whereNotNull('due_date')->get();
        } elseif ($viewMode === 'board') {
            $tasks = $query->get()->groupBy('status');
        } else {
            $tasks = $query->paginate($perPage)->withQueryString();
        }

        $users = User::active()->orderBy('name')->pluck('name', 'id');

        $statusOptions = ['pending', 'in_progress', 'completed', 'cancelled'];
        $priorityOptions = ['low', 'medium', 'high', 'urgent'];
        $typeOptions = ['call', 'email', 'meeting', 'follow_up', 'task', 'deadline', 'other'];

        $stats = [
            'total' => Task::count(),
            'pending' => Task::pending()->count(),
            'in_progress' => Task::inProgress()->count(),
            'completed_today' => Task::completed()->whereDate('completed_at', today())->count(),
            'overdue' => Task::overdue()->count(),
            'due_today' => Task::dueToday()->count(),
            'my_open' => Task::open()->byAssignee(auth()->id())->count(),
        ];

        return view('tasks.index', compact(
            'tasks', 'users', 'statusOptions', 'priorityOptions',
            'typeOptions', 'viewMode', 'stats'
        ));
    }

    public function create(Request $request)
    {
        $users = User::active()->orderBy('name')->pluck('name', 'id');
        $contacts = Contact::active()->orderBy('first_name')->get()->pluck('full_name', 'id');
        $deals = Deal::open()->orderBy('title')->pluck('title', 'id');
        $leads = Lead::open()->orderBy('title')->pluck('title', 'id');

        $taskableType = $request->get('taskable_type');
        $taskableId = $request->get('taskable_id');

        return view('tasks.create', compact(
            'users', 'contacts', 'deals', 'leads',
            'taskableType', 'taskableId'
        ));
    }

    public function store(TaskRequest $request)
    {
        try {
            $data = $request->validated();
            $data['created_by'] = auth()->id();

            if (empty($data['assigned_to'])) {
                $data['assigned_to'] = auth()->id();
            }

            // Handle polymorphic relation
            if ($request->filled('related_type') && $request->filled('related_id')) {
                $typeMap = [
                    'contact' => Contact::class,
                    'deal' => Deal::class,
                    'lead' => Lead::class,
                ];
                $data['taskable_type'] = $typeMap[$request->related_type] ?? null;
                $data['taskable_id'] = $request->related_id;
            }

            // Calculate reminder_at
            if ($request->filled('reminder_minutes') && $request->filled('due_date')) {
                $dueDateTime = $data['due_date'] . ' ' . ($data['due_time'] ?? '09:00');
                $data['reminder_at'] = \Carbon\Carbon::parse($dueDateTime)
                    ->subMinutes($data['reminder_minutes']);
            }

            $task = Task::create($data);

            log_activity('task_created', "Task '{$task->title}' was created", $task);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Task created successfully!',
                    'task' => $task->load(['assignee']),
                ]);
            }

            return redirect()
                ->route('tasks.show', $task)
                ->with('success', 'Task created successfully!');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
            return back()->withInput()->with('error', 'Failed to create task: ' . $e->getMessage());
        }
    }

    public function show(Task $task)
    {
        $task->load(['assignee', 'creator', 'taskable', 'taskNotes' => fn($q) => $q->with('creator')->latest()]);
        $users = User::active()->orderBy('name')->pluck('name', 'id');

        return view('tasks.show', compact('task', 'users'));
    }

    public function edit(Task $task)
    {
        $users = User::active()->orderBy('name')->pluck('name', 'id');
        $contacts = Contact::active()->orderBy('first_name')->get()->pluck('full_name', 'id');
        $deals = Deal::open()->orderBy('title')->pluck('title', 'id');
        $leads = Lead::open()->orderBy('title')->pluck('title', 'id');

        return view('tasks.edit', compact('task', 'users', 'contacts', 'deals', 'leads'));
    }

    public function update(TaskRequest $request, Task $task)
    {
        try {
            $data = $request->validated();

            if ($request->filled('related_type') && $request->filled('related_id')) {
                $typeMap = [
                    'contact' => Contact::class,
                    'deal' => Deal::class,
                    'lead' => Lead::class,
                ];
                $data['taskable_type'] = $typeMap[$request->related_type] ?? null;
                $data['taskable_id'] = $request->related_id;
            }

            if ($request->filled('reminder_minutes') && $request->filled('due_date')) {
                $dueDateTime = $data['due_date'] . ' ' . ($data['due_time'] ?? '09:00');
                $data['reminder_at'] = \Carbon\Carbon::parse($dueDateTime)
                    ->subMinutes($data['reminder_minutes']);
            }

            $task->update($data);

            log_activity('task_updated', "Task '{$task->title}' was updated", $task);

            if ($request->ajax()) {
                return response()->json(['success' => true, 'task' => $task->fresh()]);
            }

            return redirect()
                ->route('tasks.show', $task)
                ->with('success', 'Task updated successfully!');

        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
            return back()->withInput()->with('error', 'Failed to update task: ' . $e->getMessage());
        }
    }

    public function destroy(Task $task)
    {
        $title = $task->title;
        log_activity('task_deleted', "Task '{$title}' was deleted");
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', "Task '{$title}' deleted successfully!");
    }

    /**
     * Toggle task completion (AJAX)
     */
    public function toggleComplete(Task $task)
    {
        if ($task->status === 'completed') {
            $task->reopen();
            $message = 'Task reopened.';
        } else {
            $task->markAsCompleted();
            $message = 'Task completed!';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'task' => $task->fresh(),
        ]);
    }

    /**
     * Update task status (AJAX)
     */
    public function updateStatus(Request $request, Task $task)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);

        $oldStatus = $task->status;

        if ($request->status === 'completed') {
            $task->markAsCompleted();
        } elseif ($request->status === 'cancelled') {
            $task->markAsCancelled();
        } else {
            $task->update(['status' => $request->status, 'completed_at' => null]);
        }

        log_activity('task_status_changed', "Task '{$task->title}' status: {$oldStatus} → {$request->status}", $task);

        return response()->json([
            'success' => true,
            'message' => 'Task status updated.',
            'task' => $task->fresh(),
        ]);
    }

    /**
     * Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,complete,change_status,change_priority,assign',
            'task_ids' => 'required|array',
            'task_ids.*' => 'exists:tasks,id',
        ]);

        $taskIds = $request->task_ids;
        $action = $request->action;

        switch ($action) {
            case 'delete':
                Task::whereIn('id', $taskIds)->delete();
                $message = count($taskIds) . ' tasks deleted.';
                break;
            case 'complete':
                foreach (Task::whereIn('id', $taskIds)->get() as $task) {
                    $task->markAsCompleted();
                }
                $message = count($taskIds) . ' tasks completed.';
                break;
            case 'change_status':
                $request->validate(['status' => 'required|in:pending,in_progress,completed,cancelled']);
                Task::whereIn('id', $taskIds)->update(['status' => $request->status]);
                $message = count($taskIds) . ' tasks status updated.';
                break;
            case 'change_priority':
                $request->validate(['priority' => 'required|in:low,medium,high,urgent']);
                Task::whereIn('id', $taskIds)->update(['priority' => $request->priority]);
                $message = count($taskIds) . ' tasks priority updated.';
                break;
            case 'assign':
                $request->validate(['assigned_to' => 'required|exists:users,id']);
                Task::whereIn('id', $taskIds)->update(['assigned_to' => $request->assigned_to]);
                $message = count($taskIds) . ' tasks reassigned.';
                break;
            default:
                return back()->with('error', 'Invalid action.');
        }

        return back()->with('success', $message);
    }

    /**
     * Get calendar events (AJAX)
     */
    public function calendarEvents(Request $request)
    {
        $start = $request->get('start', now()->startOfMonth()->toDateString());
        $end = $request->get('end', now()->endOfMonth()->toDateString());

        $tasks = Task::with('assignee')
            ->whereNotNull('due_date')
            ->whereBetween('due_date', [$start, $end])
            ->get()
            ->map(fn($task) => [
                'id' => $task->id,
                'title' => $task->title,
                'start' => $task->due_date->format('Y-m-d') . ($task->due_time ? 'T' . $task->due_time : ''),
                'color' => get_priority_color($task->priority),
                'textColor' => '#fff',
                'extendedProps' => [
                    'status' => $task->status,
                    'priority' => $task->priority,
                    'type' => $task->type,
                    'assignee' => $task->assignee?->name,
                ],
            ]);

        return response()->json($tasks);
    }
}