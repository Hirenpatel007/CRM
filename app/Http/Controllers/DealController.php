<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\Contact;
use App\Models\Company;
use App\Models\Lead;
use App\Models\User;
use App\Models\Tag;
use App\Http\Requests\DealRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DealController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Deal::with(['contact', 'company', 'assignee', 'tags']);

        if ($search = $request->get('search')) {
            $query->search($search);
        }
        if ($stage = $request->get('stage')) {
            $query->byStage($stage);
        }
        if ($priority = $request->get('priority')) {
            $query->byPriority($priority);
        }
        if ($assignee = $request->get('assigned_to')) {
            $query->byAssignee($assignee);
        }
        if ($request->get('overdue') === '1') {
            $query->overdue();
        }
        if ($minValue = $request->get('min_value')) {
            $query->where('value', '>=', $minValue);
        }
        if ($maxValue = $request->get('max_value')) {
            $query->where('value', '<=', $maxValue);
        }
        if ($dateFrom = $request->get('date_from')) {
            $query->where('created_at', '>=', $dateFrom);
        }
        if ($dateTo = $request->get('date_to')) {
            $query->where('created_at', '<=', $dateTo . ' 23:59:59');
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowedSorts = ['title', 'value', 'stage', 'priority', 'probability', 'expected_close_date', 'created_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $viewMode = $request->get('view', 'pipeline');
        $perPage = $request->get('per_page', 15);

        if ($viewMode === 'pipeline') {
            $deals = $query->get()->groupBy('stage');
            $stages = ['prospecting', 'qualification', 'proposal', 'negotiation', 'closed_won', 'closed_lost'];
        } else {
            $deals = $query->paginate($perPage)->withQueryString();
            $stages = [];
        }

        $users = User::active()->orderBy('name')->pluck('name', 'id');
        $companies = Company::orderBy('name')->pluck('name', 'id');
        $tags = Tag::orderBy('name')->get();

        $stageOptions = ['prospecting', 'qualification', 'proposal', 'negotiation', 'closed_won', 'closed_lost'];
        $priorityOptions = ['low', 'medium', 'high', 'urgent'];

        // Pipeline stats
        $pipelineStats = Deal::open()
            ->select('stage', DB::raw('COUNT(*) as count'), DB::raw('SUM(value) as total_value'))
            ->groupBy('stage')
            ->get()
            ->keyBy('stage');

        $stats = [
            'total_open' => Deal::open()->count(),
            'total_open_value' => Deal::open()->sum('value'),
            'total_won_value' => Deal::won()->sum('value'),
            'won_this_month' => Deal::won()
                ->whereMonth('actual_close_date', now()->month)
                ->whereYear('actual_close_date', now()->year)
                ->sum('value'),
            'avg_deal_size' => Deal::won()->avg('value') ?: 0,
            'win_rate' => Deal::closed()->count() > 0
                ? round((Deal::won()->count() / Deal::closed()->count()) * 100, 1)
                : 0,
            'overdue' => Deal::overdue()->count(),
            'closing_this_month' => Deal::closingThisMonth()->count(),
            'weighted_pipeline' => Deal::open()->get()->sum('weighted_value'),
        ];

        return view('deals.index', compact(
            'deals', 'users', 'companies', 'tags',
            'stageOptions', 'priorityOptions',
            'viewMode', 'stages', 'pipelineStats', 'stats'
        ));
    }

    public function create(Request $request)
    {
        $users = User::active()->orderBy('name')->pluck('name', 'id');
        $companies = Company::orderBy('name')->pluck('name', 'id');
        $contacts = Contact::active()->orderBy('first_name')->get()->pluck('full_name', 'id');
        $leads = Lead::open()->orderBy('title')->pluck('title', 'id');
        $tags = Tag::orderBy('name')->get();

        $preselectedContact = $request->get('contact_id');
        $preselectedCompany = $request->get('company_id');
        $preselectedLead = $request->get('lead_id');

        return view('deals.create', compact(
            'users', 'companies', 'contacts', 'leads', 'tags',
            'preselectedContact', 'preselectedCompany', 'preselectedLead'
        ));
    }

    public function store(DealRequest $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();
            $data['created_by'] = auth()->id();

            if (empty($data['assigned_to'])) {
                $data['assigned_to'] = auth()->id();
            }

            if (isset(Deal::STAGE_PROBABILITY[$data['stage'] ?? 'prospecting'])) {
                $data['probability'] = $data['probability'] ?? Deal::STAGE_PROBABILITY[$data['stage'] ?? 'prospecting'];
            }

            $deal = Deal::create($data);

            if ($request->has('tags')) {
                $deal->tags()->sync($request->tags);
            }

            log_activity('deal_created', "Deal '{$deal->title}' was created ({$deal->formatted_value})", $deal);

            DB::commit();

            return redirect()
                ->route('deals.show', $deal)
                ->with('success', 'Deal created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to create deal: ' . $e->getMessage());
        }
    }

    public function show(Deal $deal)
    {
        $deal->load([
            'contact', 'company', 'lead', 'assignee', 'creator',
            'dealNotes' => fn($q) => $q->with('creator')->latest()->limit(10),
            'dealActivities' => fn($q) => $q->with('user')->latest()->limit(15),
            'tasks' => fn($q) => $q->with('assignee')->orderBy('due_date')->limit(10),
            'tags',
        ]);

        $dealStats = [
            'open_tasks' => $deal->tasks()->open()->count(),
            'completed_tasks' => $deal->tasks()->completed()->count(),
            'total_notes' => $deal->dealNotes()->count(),
            'days_open' => $deal->created_at->diffInDays(now()),
            'days_in_stage' => $deal->days_in_stage,
        ];

        $stageHistory = $deal->dealActivities()
            ->where('type', 'deal_stage_changed')
            ->latest()
            ->get();

        $users = User::active()->orderBy('name')->pluck('name', 'id');

        return view('deals.show', compact('deal', 'dealStats', 'stageHistory', 'users'));
    }

    public function edit(Deal $deal)
    {
        $users = User::active()->orderBy('name')->pluck('name', 'id');
        $companies = Company::orderBy('name')->pluck('name', 'id');
        $contacts = Contact::active()->orderBy('first_name')->get()->pluck('full_name', 'id');
        $leads = Lead::orderBy('title')->pluck('title', 'id');
        $tags = Tag::orderBy('name')->get();
        $selectedTags = $deal->tags->pluck('id')->toArray();

        return view('deals.edit', compact('deal', 'users', 'companies', 'contacts', 'leads', 'tags', 'selectedTags'));
    }

    public function update(DealRequest $request, Deal $deal)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();
            $oldStage = $deal->stage;

            $deal->update($data);

            if (isset($data['stage']) && $data['stage'] !== $oldStage) {
                log_activity('deal_stage_changed',
                    "Deal '{$deal->title}' moved from {$oldStage} to {$data['stage']}",
                    $deal,
                    ['old_stage' => $oldStage, 'new_stage' => $data['stage']]
                );
            }

            if ($request->has('tags')) {
                $deal->tags()->sync($request->tags);
            } else {
                $deal->tags()->detach();
            }

            log_activity('deal_updated', "Deal '{$deal->title}' was updated", $deal);

            DB::commit();

            return redirect()
                ->route('deals.show', $deal)
                ->with('success', 'Deal updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to update deal: ' . $e->getMessage());
        }
    }

    public function destroy(Deal $deal)
    {
        try {
            $title = $deal->title;
            log_activity('deal_deleted', "Deal '{$title}' was deleted");
            $deal->tags()->detach();
            $deal->delete();

            return redirect()
                ->route('deals.index')
                ->with('success', "Deal '{$title}' deleted successfully!");

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete deal: ' . $e->getMessage());
        }
    }

    /**
     * Update deal stage (AJAX for pipeline drag-drop)
     */
    public function updateStage(Request $request, Deal $deal)
    {
        $request->validate([
            'stage' => 'required|in:prospecting,qualification,proposal,negotiation,closed_won,closed_lost',
        ]);

        $deal->moveToStage($request->stage);

        return response()->json([
            'success' => true,
            'message' => 'Deal stage updated',
            'deal' => $deal->fresh()->load(['contact', 'company', 'assignee']),
        ]);
    }

    /**
     * Mark deal as won
     */
    public function markWon(Request $request, Deal $deal)
    {
        $deal->markAsWon();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Deal marked as won!']);
        }

        return back()->with('success', "Deal '{$deal->title}' marked as won!");
    }

    /**
     * Mark deal as lost
     */
    public function markLost(Request $request, Deal $deal)
    {
        $request->validate(['reason' => 'nullable|string|max:500']);

        $deal->markAsLost();

        if ($request->reason) {
            $deal->update([
                'notes' => ($deal->notes ? $deal->notes . "\n\n" : '') . "Lost Reason: " . $request->reason,
            ]);
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Deal marked as lost.']);
        }

        return back()->with('success', "Deal '{$deal->title}' marked as lost.");
    }

    /**
     * Reopen a closed deal
     */
    public function reopen(Deal $deal)
    {
        $deal->reopenDeal();

        return back()->with('success', "Deal '{$deal->title}' has been reopened.");
    }

    /**
     * Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,change_stage,change_priority,assign',
            'deal_ids' => 'required|array',
            'deal_ids.*' => 'exists:deals,id',
        ]);

        $dealIds = $request->deal_ids;
        $action = $request->action;

        switch ($action) {
            case 'delete':
                Deal::whereIn('id', $dealIds)->delete();
                $message = count($dealIds) . ' deals deleted.';
                break;
            case 'change_stage':
                $request->validate(['stage' => 'required|in:prospecting,qualification,proposal,negotiation,closed_won,closed_lost']);
                foreach (Deal::whereIn('id', $dealIds)->get() as $deal) {
                    $deal->moveToStage($request->stage);
                }
                $message = count($dealIds) . ' deals stage updated.';
                break;
            case 'change_priority':
                $request->validate(['priority' => 'required|in:low,medium,high,urgent']);
                Deal::whereIn('id', $dealIds)->update(['priority' => $request->priority]);
                $message = count($dealIds) . ' deals priority updated.';
                break;
            case 'assign':
                $request->validate(['assigned_to' => 'required|exists:users,id']);
                Deal::whereIn('id', $dealIds)->update(['assigned_to' => $request->assigned_to]);
                $message = count($dealIds) . ' deals reassigned.';
                break;
            default:
                return back()->with('error', 'Invalid action.');
        }

        log_activity('deals_bulk_action', "Bulk '{$action}' on " . count($dealIds) . " deals");

        return back()->with('success', $message);
    }

    /**
     * Export deals
     */
    public function export(Request $request)
    {
        $query = Deal::with(['contact', 'company', 'assignee']);

        if ($request->has('ids')) {
            $query->whereIn('id', $request->ids);
        }

        $deals = $query->get();
        $filename = 'deals_' . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($deals) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'ID', 'Title', 'Value', 'Currency', 'Stage', 'Priority', 'Probability',
                'Contact', 'Company', 'Expected Close', 'Actual Close', 'Assigned To', 'Created At'
            ]);
            foreach ($deals as $deal) {
                fputcsv($file, [
                    $deal->id, $deal->title, $deal->value, $deal->currency,
                    $deal->stage, $deal->priority, $deal->probability,
                    $deal->contact?->full_name, $deal->company?->name,
                    $deal->expected_close_date?->format('Y-m-d'),
                    $deal->actual_close_date?->format('Y-m-d'),
                    $deal->assignee?->name, $deal->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}