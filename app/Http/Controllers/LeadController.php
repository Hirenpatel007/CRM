<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Contact;
use App\Models\Company;
use App\Models\User;
use App\Models\Tag;
use App\Http\Requests\LeadRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeadController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Lead::with(['assignee', 'company', 'contact', 'tags']);

        if ($search = $request->get('search')) {
            $query->search($search);
        }

        if ($status = $request->get('status')) {
            $query->byStatus($status);
        }

        if ($priority = $request->get('priority')) {
            $query->byPriority($priority);
        }

        if ($source = $request->get('source')) {
            $query->bySource($source);
        }

        if ($assignee = $request->get('assigned_to')) {
            $query->byAssignee($assignee);
        }

        if ($request->get('overdue') === '1') {
            $query->overdue();
        }

        if ($request->get('hot') === '1') {
            $query->hotLeads();
        }

        if ($dateFrom = $request->get('date_from')) {
            $query->where('created_at', '>=', $dateFrom);
        }
        if ($dateTo = $request->get('date_to')) {
            $query->where('created_at', '<=', $dateTo . ' 23:59:59');
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowedSorts = ['title', 'first_name', 'last_name', 'status', 'priority', 'score', 'estimated_value', 'expected_close_date', 'created_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $viewMode = $request->get('view', 'table');
        $perPage = $request->get('per_page', 15);

        if ($viewMode === 'kanban') {
            $leads = $query->get()->groupBy('status');
            $statuses = ['new', 'contacted', 'qualified', 'unqualified', 'converted', 'lost'];
        } else {
            $leads = $query->paginate($perPage)->withQueryString();
            $statuses = [];
        }

        $users = User::active()->orderBy('name')->pluck('name', 'id');
        $companies = Company::orderBy('name')->pluck('name', 'id');
        $tags = Tag::orderBy('name')->get();

        $statusOptions = ['new', 'contacted', 'qualified', 'unqualified', 'converted', 'lost'];
        $priorityOptions = ['low', 'medium', 'high', 'urgent'];
        $sourceOptions = ['website', 'referral', 'social_media', 'email', 'phone', 'advertisement', 'trade_show', 'cold_call', 'other'];

        $stats = [
            'total' => Lead::count(),
            'new' => Lead::new()->count(),
            'qualified' => Lead::qualified()->count(),
            'converted' => Lead::converted()->count(),
            'open' => Lead::open()->count(),
            'overdue' => Lead::overdue()->count(),
            'hot' => Lead::hotLeads()->count(),
            'total_value' => Lead::open()->sum('estimated_value'),
            'avg_score' => round(Lead::open()->avg('score'), 1),
        ];

        return view('leads.index', compact(
            'leads', 'users', 'companies', 'tags',
            'statusOptions', 'priorityOptions', 'sourceOptions',
            'viewMode', 'statuses', 'stats'
        ));
    }

    public function create(Request $request)
    {
        $users = User::active()->orderBy('name')->pluck('name', 'id');
        $companies = Company::orderBy('name')->pluck('name', 'id');
        $contacts = Contact::active()->orderBy('first_name')->get()->pluck('full_name', 'id');
        $tags = Tag::orderBy('name')->get();

        $preselectedContact = $request->get('contact_id');
        $preselectedCompany = $request->get('company_id');

        return view('leads.create', compact(
            'users', 'companies', 'contacts', 'tags',
            'preselectedContact', 'preselectedCompany'
        ));
    }

    public function store(LeadRequest $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();
            $data['created_by'] = auth()->id();

            if (empty($data['assigned_to'])) {
                $data['assigned_to'] = auth()->id();
            }

            $lead = Lead::create($data);

            if ($request->has('tags')) {
                $lead->tags()->sync($request->tags);
            }

            $lead->updateScore();

            log_activity('lead_created', "Lead '{$lead->title}' was created", $lead);

            DB::commit();

            return redirect()
                ->route('leads.show', $lead)
                ->with('success', 'Lead created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to create lead: ' . $e->getMessage());
        }
    }

    public function show(Lead $lead)
    {
        $lead->load([
            'assignee', 'creator', 'company', 'contact',
            'deals' => fn($q) => $q->latest()->limit(10),
            'leadNotes' => fn($q) => $q->with('creator')->latest()->limit(10),
            'leadActivities' => fn($q) => $q->with('user')->latest()->limit(15),
            'tasks' => fn($q) => $q->with('assignee')->orderBy('due_date')->limit(10),
            'tags',
        ]);

        $leadStats = [
            'total_deals' => $lead->deals()->count(),
            'total_deal_value' => $lead->deals()->sum('value'),
            'open_tasks' => $lead->tasks()->open()->count(),
            'total_notes' => $lead->leadNotes()->count(),
            'days_since_created' => $lead->created_at->diffInDays(now()),
        ];

        $users = User::active()->orderBy('name')->pluck('name', 'id');

        return view('leads.show', compact('lead', 'leadStats', 'users'));
    }

    public function edit(Lead $lead)
    {
        $users = User::active()->orderBy('name')->pluck('name', 'id');
        $companies = Company::orderBy('name')->pluck('name', 'id');
        $contacts = Contact::active()->orderBy('first_name')->get()->pluck('full_name', 'id');
        $tags = Tag::orderBy('name')->get();
        $selectedTags = $lead->tags->pluck('id')->toArray();

        return view('leads.edit', compact('lead', 'users', 'companies', 'contacts', 'tags', 'selectedTags'));
    }

    public function update(LeadRequest $request, Lead $lead)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();
            $lead->update($data);

            if ($request->has('tags')) {
                $lead->tags()->sync($request->tags);
            } else {
                $lead->tags()->detach();
            }

            $lead->updateScore();

            log_activity('lead_updated', "Lead '{$lead->title}' was updated", $lead);

            DB::commit();

            return redirect()
                ->route('leads.show', $lead)
                ->with('success', 'Lead updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to update lead: ' . $e->getMessage());
        }
    }

    public function destroy(Lead $lead)
    {
        try {
            $title = $lead->title;
            log_activity('lead_deleted', "Lead '{$title}' was deleted");
            $lead->tags()->detach();
            $lead->delete();

            return redirect()
                ->route('leads.index')
                ->with('success', "Lead '{$title}' deleted successfully!");

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete lead: ' . $e->getMessage());
        }
    }

    /**
     * Update lead status (AJAX for Kanban)
     */
    public function updateStatus(Request $request, Lead $lead)
    {
        $request->validate([
            'status' => 'required|in:new,contacted,qualified,unqualified,converted,lost',
        ]);

        $oldStatus = $lead->status;
        $lead->update(['status' => $request->status]);
        $lead->updateScore();

        log_activity('lead_status_changed', "Lead '{$lead->title}' status changed from {$oldStatus} to {$request->status}", $lead);

        return response()->json([
            'success' => true,
            'message' => 'Lead status updated',
            'lead' => $lead->fresh(),
        ]);
    }

    /**
     * Convert lead to deal
     */
    public function convert(Request $request, Lead $lead)
    {
        $request->validate([
            'deal_title' => 'nullable|string|max:255',
            'deal_value' => 'nullable|numeric|min:0',
            'deal_stage' => 'nullable|in:prospecting,qualification,proposal,negotiation',
        ]);

        try {
            DB::beginTransaction();

            // Create contact if not linked
            if (!$lead->contact_id) {
                $contact = Contact::create([
                    'first_name' => $lead->first_name,
                    'last_name' => $lead->last_name,
                    'email' => $lead->email,
                    'phone' => $lead->phone,
                    'job_title' => $lead->job_title,
                    'company_id' => $lead->company_id,
                    'source' => $lead->source,
                    'owner_id' => $lead->assigned_to ?? auth()->id(),
                    'status' => 'active',
                ]);

                $lead->update(['contact_id' => $contact->id]);
            }

            // Create company if provided name but no link
            if (!$lead->company_id && $lead->company_name) {
                $company = Company::firstOrCreate(
                    ['name' => $lead->company_name],
                    [
                        'website' => $lead->website,
                        'owner_id' => auth()->id(),
                    ]
                );
                $lead->update(['company_id' => $company->id]);

                if ($lead->contact_id) {
                    Contact::where('id', $lead->contact_id)->update(['company_id' => $company->id]);
                }
            }

            $deal = $lead->convertToDeal([
                'title' => $request->deal_title ?? $lead->title,
                'value' => $request->deal_value ?? $lead->estimated_value ?? 0,
                'stage' => $request->deal_stage ?? 'prospecting',
            ]);

            DB::commit();

            return redirect()
                ->route('deals.show', $deal)
                ->with('success', "Lead converted to deal successfully!");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to convert lead: ' . $e->getMessage());
        }
    }

    /**
     * Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,change_status,change_priority,assign,add_tag',
            'lead_ids' => 'required|array',
            'lead_ids.*' => 'exists:leads,id',
        ]);

        $leadIds = $request->lead_ids;
        $action = $request->action;

        switch ($action) {
            case 'delete':
                Lead::whereIn('id', $leadIds)->delete();
                $message = count($leadIds) . ' leads deleted.';
                break;
            case 'change_status':
                $request->validate(['status' => 'required|in:new,contacted,qualified,unqualified,converted,lost']);
                Lead::whereIn('id', $leadIds)->update(['status' => $request->status]);
                $message = count($leadIds) . ' leads status updated.';
                break;
            case 'change_priority':
                $request->validate(['priority' => 'required|in:low,medium,high,urgent']);
                Lead::whereIn('id', $leadIds)->update(['priority' => $request->priority]);
                $message = count($leadIds) . ' leads priority updated.';
                break;
            case 'assign':
                $request->validate(['assigned_to' => 'required|exists:users,id']);
                Lead::whereIn('id', $leadIds)->update(['assigned_to' => $request->assigned_to]);
                $message = count($leadIds) . ' leads reassigned.';
                break;
            case 'add_tag':
                $request->validate(['tag_id' => 'required|exists:tags,id']);
                foreach (Lead::whereIn('id', $leadIds)->get() as $lead) {
                    $lead->tags()->syncWithoutDetaching([$request->tag_id]);
                }
                $message = 'Tag added to ' . count($leadIds) . ' leads.';
                break;
            default:
                return back()->with('error', 'Invalid action.');
        }

        log_activity('leads_bulk_action', "Bulk '{$action}' on " . count($leadIds) . " leads");

        return back()->with('success', $message);
    }

    /**
     * Export leads
     */
    public function export(Request $request)
    {
        $query = Lead::with(['assignee', 'company']);

        if ($request->has('ids')) {
            $query->whereIn('id', $request->ids);
        }
        if ($status = $request->get('status')) {
            $query->byStatus($status);
        }

        $leads = $query->get();
        $filename = 'leads_' . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($leads) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'ID', 'Title', 'First Name', 'Last Name', 'Email', 'Phone',
                'Company', 'Status', 'Priority', 'Source', 'Score',
                'Estimated Value', 'Expected Close Date', 'Assigned To', 'Created At'
            ]);
            foreach ($leads as $lead) {
                fputcsv($file, [
                    $lead->id, $lead->title, $lead->first_name, $lead->last_name,
                    $lead->email, $lead->phone, $lead->company_name,
                    $lead->status, $lead->priority, $lead->source, $lead->score,
                    $lead->estimated_value, $lead->expected_close_date?->format('Y-m-d'),
                    $lead->assignee?->name, $lead->created_at->format('Y-m-d H:i:s'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}