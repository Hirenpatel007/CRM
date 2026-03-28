<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class CompanyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display listing of companies
     */
    public function index(Request $request)
    {
        $query = Company::with(['owner', 'tags'])
            ->withCount(['contacts', 'deals', 'leads']);

        // Search
        if ($search = $request->get('search')) {
            $query->search($search);
        }

        // Filter by industry
        if ($industry = $request->get('industry')) {
            $query->byIndustry($industry);
        }

        // Filter by size
        if ($size = $request->get('company_size')) {
            $query->bySize($size);
        }

        // Filter by country
        if ($country = $request->get('country')) {
            $query->byCountry($country);
        }

        // Filter by owner
        if ($ownerId = $request->get('owner_id')) {
            $query->byOwner($ownerId);
        }

        // Filter by tag
        if ($tagId = $request->get('tag_id')) {
            $query->whereHas('tags', fn($q) => $q->where('tags.id', $tagId));
        }

        // Filter by revenue range
        if ($minRevenue = $request->get('min_revenue')) {
            $query->where('annual_revenue', '>=', $minRevenue);
        }
        if ($maxRevenue = $request->get('max_revenue')) {
            $query->where('annual_revenue', '<=', $maxRevenue);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowedSorts = ['name', 'industry', 'annual_revenue', 'created_at', 'contacts_count', 'deals_count'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        // View mode
        $viewMode = $request->get('view', 'table');

        $perPage = $request->get('per_page', 15);
        $companies = $query->paginate($perPage)->withQueryString();

        // Supporting data
        $owners = User::active()->orderBy('name')->pluck('name', 'id');
        $tags = Tag::orderBy('name')->get();
        $industries = Company::distinct()->whereNotNull('industry')->pluck('industry')->sort();
        $countries = Company::distinct()->whereNotNull('country')->pluck('country')->sort();
        $sizeOptions = ['1-10', '11-50', '51-200', '201-500', '501-1000', '1000+'];

        // Stats
        $stats = [
            'total' => Company::count(),
            'total_revenue' => Company::sum('annual_revenue'),
            'avg_revenue' => Company::avg('annual_revenue'),
            'new_this_month' => Company::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)->count(),
        ];

        return view('companies.index', compact(
            'companies',
            'owners',
            'tags',
            'industries',
            'countries',
            'sizeOptions',
            'viewMode',
            'stats'
        ));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $owners = User::active()->orderBy('name')->pluck('name', 'id');
        $tags = Tag::orderBy('name')->get();

        return view('companies.create', compact('owners', 'tags'));
    }

    /**
     * Store new company
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'industry' => 'nullable|string|max:100',
            'company_size' => 'nullable|in:1-10,11-50,51-200,201-500,501-1000,1000+',
            'annual_revenue' => 'nullable|numeric|min:0',
            'description' => 'nullable|string|max:2000',
            'owner_id' => 'nullable|exists:users,id',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        try {
            DB::beginTransaction();

            $data = $request->except(['logo', 'tags']);

            if ($request->hasFile('logo')) {
                $data['logo'] = $request->file('logo')->store('companies/logos', 'public');
            }

            if (empty($data['owner_id'])) {
                $data['owner_id'] = auth()->id();
            }

            $company = Company::create($data);

            if ($request->has('tags')) {
                $company->tags()->sync($request->tags);
            }

            log_activity('company_created', "Company '{$company->name}' was created", $company);

            DB::commit();

            return redirect()
                ->route('companies.show', $company)
                ->with('success', 'Company created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to create company: ' . $e->getMessage());
        }
    }

    /**
     * Show single company
     */
    public function show(Company $company)
    {
        $company->load([
            'owner',
            'contacts' => fn($q) => $q->with('owner')->latest()->limit(20),
            'leads' => fn($q) => $q->with('assignee')->latest()->limit(10),
            'deals' => fn($q) => $q->with('assignee')->latest()->limit(10),
            'notes' => fn($q) => $q->with('creator')->latest()->limit(10),
            'activities' => fn($q) => $q->with('user')->latest()->limit(15),
            'tasks' => fn($q) => $q->with('assignee')->open()->orderBy('due_date')->limit(10),
            'tags',
        ]);

        $companyStats = [
            'total_contacts' => $company->contacts()->count(),
            'total_deals' => $company->deals()->count(),
            'open_deals' => $company->getOpenDealsCount(),
            'total_deal_value' => $company->getTotalDealValue(),
            'won_deal_value' => $company->getWonDealValue(),
            'total_leads' => $company->leads()->count(),
            'open_leads' => $company->leads()->open()->count(),
            'total_tasks' => $company->tasks()->count(),
            'open_tasks' => $company->tasks()->open()->count(),
        ];

        // Deal stages breakdown
        $dealsByStage = $company->deals()
            ->select('stage', DB::raw('COUNT(*) as count'), DB::raw('SUM(value) as total_value'))
            ->groupBy('stage')
            ->get();

        $users = User::active()->orderBy('name')->pluck('name', 'id');

        return view('companies.show', compact('company', 'companyStats', 'dealsByStage', 'users'));
    }

    /**
     * Show edit form
     */
    public function edit(Company $company)
    {
        $owners = User::active()->orderBy('name')->pluck('name', 'id');
        $tags = Tag::orderBy('name')->get();
        $selectedTags = $company->tags->pluck('id')->toArray();

        return view('companies.edit', compact('company', 'owners', 'tags', 'selectedTags'));
    }

    /**
     * Update company
     */
    public function update(Request $request, Company $company)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'industry' => 'nullable|string|max:100',
            'company_size' => 'nullable|in:1-10,11-50,51-200,201-500,501-1000,1000+',
            'annual_revenue' => 'nullable|numeric|min:0',
            'description' => 'nullable|string|max:2000',
            'owner_id' => 'nullable|exists:users,id',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        try {
            DB::beginTransaction();

            $data = $request->except(['logo', 'tags']);

            if ($request->hasFile('logo')) {
                if ($company->logo) {
                    Storage::disk('public')->delete($company->logo);
                }
                $data['logo'] = $request->file('logo')->store('companies/logos', 'public');
            }

            $company->update($data);

            if ($request->has('tags')) {
                $company->tags()->sync($request->tags);
            } else {
                $company->tags()->detach();
            }

            log_activity('company_updated', "Company '{$company->name}' was updated", $company);

            DB::commit();

            return redirect()
                ->route('companies.show', $company)
                ->with('success', 'Company updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to update company: ' . $e->getMessage());
        }
    }

    /**
     * Delete company
     */
    public function destroy(Company $company)
    {
        try {
            $name = $company->name;

            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }

            log_activity('company_deleted', "Company '{$name}' was deleted");

            $company->tags()->detach();
            $company->delete();

            return redirect()
                ->route('companies.index')
                ->with('success', "Company '{$name}' deleted successfully!");

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete company: ' . $e->getMessage());
        }
    }

    /**
     * Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,change_owner,add_tag,export',
            'company_ids' => 'required|array',
            'company_ids.*' => 'exists:companies,id',
        ]);

        $companyIds = $request->company_ids;
        $action = $request->action;

        switch ($action) {
            case 'delete':
                Company::whereIn('id', $companyIds)->delete();
                $message = count($companyIds) . ' companies deleted successfully.';
                break;

            case 'change_owner':
                $request->validate(['owner_id' => 'required|exists:users,id']);
                Company::whereIn('id', $companyIds)->update(['owner_id' => $request->owner_id]);
                $message = count($companyIds) . ' companies reassigned.';
                break;

            case 'add_tag':
                $request->validate(['tag_id' => 'required|exists:tags,id']);
                $companies = Company::whereIn('id', $companyIds)->get();
                foreach ($companies as $company) {
                    $company->tags()->syncWithoutDetaching([$request->tag_id]);
                }
                $message = 'Tag added to ' . count($companyIds) . ' companies.';
                break;

            case 'export':
                return $this->exportCompanies($companyIds);

            default:
                return back()->with('error', 'Invalid action.');
        }

        log_activity('companies_bulk_action', "Bulk action '{$action}' on " . count($companyIds) . " companies");

        return back()->with('success', $message);
    }

    /**
     * Export companies
     */
    public function export(Request $request)
    {
        $query = Company::with(['owner']);

        if ($request->has('ids')) {
            $query->whereIn('id', $request->ids);
        }

        $companies = $query->get();

        $filename = 'companies_' . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($companies) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'ID', 'Name', 'Email', 'Phone', 'Website', 'Industry',
                'Company Size', 'Annual Revenue', 'Address', 'City', 'State',
                'Country', 'Zip Code', 'Owner', 'Created At'
            ]);

            foreach ($companies as $company) {
                fputcsv($file, [
                    $company->id,
                    $company->name,
                    $company->email,
                    $company->phone,
                    $company->website,
                    $company->industry,
                    $company->company_size,
                    $company->annual_revenue,
                    $company->address,
                    $company->city,
                    $company->state,
                    $company->country,
                    $company->zip_code,
                    $company->owner?->name,
                    $company->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * AJAX: Quick update field
     */
    public function quickUpdate(Request $request, Company $company)
    {
        $field = $request->get('field');
        $value = $request->get('value');

        $allowedFields = ['owner_id', 'industry', 'phone', 'email', 'website'];

        if (!in_array($field, $allowedFields)) {
            return response()->json(['error' => 'Field not allowed'], 422);
        }

        $company->update([$field => $value]);

        log_activity('company_quick_update', "Company '{$company->name}' field '{$field}' updated", $company);

        return response()->json([
            'success' => true,
            'message' => 'Company updated successfully',
            'company' => $company->fresh()
        ]);
    }

    /**
     * AJAX: Get company contacts
     */
    public function getContacts(Company $company)
    {
        $contacts = $company->contacts()
            ->with('owner')
            ->orderBy('first_name')
            ->get()
            ->map(fn($c) => [
                'id' => $c->id,
                'name' => $c->full_name,
                'email' => $c->email,
                'phone' => $c->phone,
                'job_title' => $c->job_title,
                'status' => $c->status,
                'avatar_url' => $c->avatar_url,
            ]);

        return response()->json(['contacts' => $contacts]);
    }

    private function exportCompanies($companyIds)
    {
        return $this->export(new Request(['ids' => $companyIds]));
    }
}