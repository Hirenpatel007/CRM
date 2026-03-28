<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Company;
use App\Models\User;
use App\Models\Tag;
use Illuminate\Http\Request;
use App\Http\Requests\ContactRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display listing of contacts
     */
    public function index(Request $request)
    {
        $query = Contact::with(['company', 'owner', 'tags']);

        // Search
        if ($search = $request->get('search')) {
            $query->search($search);
        }

        // Filter by status
        if ($status = $request->get('status')) {
            $query->byStatus($status);
        }

        // Filter by source
        if ($source = $request->get('source')) {
            $query->bySource($source);
        }

        // Filter by company
        if ($companyId = $request->get('company_id')) {
            $query->byCompany($companyId);
        }

        // Filter by owner
        if ($ownerId = $request->get('owner_id')) {
            $query->byOwner($ownerId);
        }

        // Filter by tag
        if ($tagId = $request->get('tag_id')) {
            $query->whereHas('tags', fn($q) => $q->where('tags.id', $tagId));
        }

        // Filter by date range
        if ($dateFrom = $request->get('date_from')) {
            $query->where('created_at', '>=', $dateFrom);
        }
        if ($dateTo = $request->get('date_to')) {
            $query->where('created_at', '<=', $dateTo . ' 23:59:59');
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowedSorts = ['first_name', 'last_name', 'email', 'status', 'created_at', 'updated_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        // View mode
        $viewMode = $request->get('view', 'table');

        // Pagination
        $perPage = $request->get('per_page', 15);
        $contacts = $query->paginate($perPage)->withQueryString();

        // Supporting data for filters
        $companies = Company::orderBy('name')->pluck('name', 'id');
        $owners = User::active()->orderBy('name')->pluck('name', 'id');
        $tags = Tag::orderBy('name')->get();
        $statusOptions = ['active', 'inactive', 'archived'];
        $sourceOptions = ['website', 'referral', 'social_media', 'email', 'phone', 'advertisement', 'trade_show', 'other'];

        // Stats
        $stats = [
            'total' => Contact::count(),
            'active' => Contact::active()->count(),
            'inactive' => Contact::inactive()->count(),
            'new_this_month' => Contact::recentlyCreated(30)->count(),
        ];

        return view('contacts.index', compact(
            'contacts',
            'companies',
            'owners',
            'tags',
            'statusOptions',
            'sourceOptions',
            'viewMode',
            'stats'
        ));
    }

    /**
     * Show create form
     */
    public function create(Request $request)
    {
        $companies = Company::orderBy('name')->pluck('name', 'id');
        $owners = User::active()->orderBy('name')->pluck('name', 'id');
        $tags = Tag::orderBy('name')->get();

        $preselectedCompany = $request->get('company_id');

        return view('contacts.create', compact('companies', 'owners', 'tags', 'preselectedCompany'));
    }

    /**
     * Store new contact
     */
    public function store(ContactRequest $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();

            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                $data['avatar'] = $request->file('avatar')->store('contacts/avatars', 'public');
            }

            // Set owner
            if (empty($data['owner_id'])) {
                $data['owner_id'] = auth()->id();
            }

            $contact = Contact::create($data);

            // Attach tags
            if ($request->has('tags')) {
                $contact->tags()->sync($request->tags);
            }

            // Log activity
            log_activity('contact_created', "Contact '{$contact->full_name}' was created", $contact);

            DB::commit();

            return redirect()
                ->route('contacts.show', $contact)
                ->with('success', 'Contact created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Failed to create contact: ' . $e->getMessage());
        }
    }

    /**
     * Show single contact
     */
    public function show(Contact $contact)
    {
        $contact->load([
            'company',
            'owner',
            'leads' => fn($q) => $q->latest()->limit(10),
            'deals' => fn($q) => $q->latest()->limit(10),
            'contactNotes' => fn($q) => $q->with('creator')->latest()->limit(10),
            'contactActivities' => fn($q) => $q->with('user')->latest()->limit(15),
            'tasks' => fn($q) => $q->with('assignee')->open()->orderBy('due_date')->limit(10),
            'tags',
        ]);

        // Contact statistics
        $contactStats = [
            'total_deals' => $contact->deals()->count(),
            'open_deals' => $contact->getOpenDealsCount(),
            'total_deal_value' => $contact->getTotalDealValue(),
            'won_deal_value' => $contact->deals()->won()->sum('value'),
            'total_leads' => $contact->leads()->count(),
            'open_tasks' => $contact->tasks()->open()->count(),
            'total_notes' => $contact->contactNotes()->count(),
            'last_activity' => $contact->getLastActivityDate(),
        ];

        $users = User::active()->orderBy('name')->pluck('name', 'id');

        return view('contacts.show', compact('contact', 'contactStats', 'users'));
    }

    /**
     * Show edit form
     */
    public function edit(Contact $contact)
    {
        $companies = Company::orderBy('name')->pluck('name', 'id');
        $owners = User::active()->orderBy('name')->pluck('name', 'id');
        $tags = Tag::orderBy('name')->get();
        $selectedTags = $contact->tags->pluck('id')->toArray();

        return view('contacts.edit', compact('contact', 'companies', 'owners', 'tags', 'selectedTags'));
    }

    /**
     * Update contact
     */
    public function update(ContactRequest $request, Contact $contact)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();

            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                // Delete old avatar
                if ($contact->avatar) {
                    Storage::disk('public')->delete($contact->avatar);
                }
                $data['avatar'] = $request->file('avatar')->store('contacts/avatars', 'public');
            }

            $contact->update($data);

            // Sync tags
            if ($request->has('tags')) {
                $contact->tags()->sync($request->tags);
            } else {
                $contact->tags()->detach();
            }

            // Log activity
            log_activity('contact_updated', "Contact '{$contact->full_name}' was updated", $contact);

            DB::commit();

            return redirect()
                ->route('contacts.show', $contact)
                ->with('success', 'Contact updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Failed to update contact: ' . $e->getMessage());
        }
    }

    /**
     * Delete contact
     */
    public function destroy(Contact $contact)
    {
        try {
            $name = $contact->full_name;

            // Delete avatar
            if ($contact->avatar) {
                Storage::disk('public')->delete($contact->avatar);
            }

            // Log activity before deletion
            log_activity('contact_deleted', "Contact '{$name}' was deleted");

            $contact->tags()->detach();
            $contact->delete();

            return redirect()
                ->route('contacts.index')
                ->with('success', "Contact '{$name}' deleted successfully!");

        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete contact: ' . $e->getMessage());
        }
    }

    /**
     * Bulk actions
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,change_status,change_owner,add_tag,export',
            'contact_ids' => 'required|array',
            'contact_ids.*' => 'exists:contacts,id',
        ]);

        $contactIds = $request->contact_ids;
        $action = $request->action;

        switch ($action) {
            case 'delete':
                Contact::whereIn('id', $contactIds)->delete();
                $message = count($contactIds) . ' contacts deleted successfully.';
                break;

            case 'change_status':
                $request->validate(['status' => 'required|in:active,inactive,archived']);
                Contact::whereIn('id', $contactIds)->update(['status' => $request->status]);
                $message = count($contactIds) . ' contacts status updated.';
                break;

            case 'change_owner':
                $request->validate(['owner_id' => 'required|exists:users,id']);
                Contact::whereIn('id', $contactIds)->update(['owner_id' => $request->owner_id]);
                $message = count($contactIds) . ' contacts reassigned.';
                break;

            case 'add_tag':
                $request->validate(['tag_id' => 'required|exists:tags,id']);
                $contacts = Contact::whereIn('id', $contactIds)->get();
                foreach ($contacts as $contact) {
                    $contact->tags()->syncWithoutDetaching([$request->tag_id]);
                }
                $message = 'Tag added to ' . count($contactIds) . ' contacts.';
                break;

            case 'export':
                return $this->exportContacts($contactIds);

            default:
                return back()->with('error', 'Invalid action.');
        }

        log_activity('contacts_bulk_action', "Bulk action '{$action}' on " . count($contactIds) . " contacts");

        return back()->with('success', $message);
    }

    /**
     * Export contacts
     */
    public function export(Request $request)
    {
        $query = Contact::with(['company', 'owner']);

        if ($request->has('ids')) {
            $query->whereIn('id', $request->ids);
        }

        $contacts = $query->get();

        $filename = 'contacts_' . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($contacts) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'ID', 'First Name', 'Last Name', 'Email', 'Phone', 'Mobile',
                'Job Title', 'Department', 'Company', 'Status', 'Source',
                'Address', 'City', 'State', 'Country', 'Zip Code',
                'Owner', 'Created At'
            ]);

            foreach ($contacts as $contact) {
                fputcsv($file, [
                    $contact->id,
                    $contact->first_name,
                    $contact->last_name,
                    $contact->email,
                    $contact->phone,
                    $contact->mobile,
                    $contact->job_title,
                    $contact->department,
                    $contact->company?->name,
                    $contact->status,
                    $contact->source,
                    $contact->address,
                    $contact->city,
                    $contact->state,
                    $contact->country,
                    $contact->zip_code,
                    $contact->owner?->name,
                    $contact->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Import contacts form
     */
    public function importForm()
    {
        return view('contacts.import');
    }

    /**
     * Process import
     */
    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|mimes:csv,txt|max:10240',
        ]);

        try {
            $file = $request->file('csv_file');
            $data = array_map('str_getcsv', file($file->getPathname()));

            $headers = array_shift($data);
            $headers = array_map('strtolower', array_map('trim', $headers));

            $imported = 0;
            $errors = [];

            DB::beginTransaction();

            foreach ($data as $index => $row) {
                try {
                    if (count($row) < 2) continue;

                    $rowData = array_combine($headers, $row);

                    $contact = Contact::create([
                        'first_name' => $rowData['first_name'] ?? $rowData['first name'] ?? 'Unknown',
                        'last_name' => $rowData['last_name'] ?? $rowData['last name'] ?? '',
                        'email' => $rowData['email'] ?? null,
                        'phone' => $rowData['phone'] ?? null,
                        'mobile' => $rowData['mobile'] ?? null,
                        'job_title' => $rowData['job_title'] ?? $rowData['job title'] ?? null,
                        'department' => $rowData['department'] ?? null,
                        'address' => $rowData['address'] ?? null,
                        'city' => $rowData['city'] ?? null,
                        'state' => $rowData['state'] ?? null,
                        'country' => $rowData['country'] ?? null,
                        'zip_code' => $rowData['zip_code'] ?? $rowData['zip code'] ?? null,
                        'status' => 'active',
                        'source' => $rowData['source'] ?? 'other',
                        'owner_id' => auth()->id(),
                    ]);

                    $imported++;
                } catch (\Exception $e) {
                    $errors[] = "Row " . ($index + 2) . ": " . $e->getMessage();
                }
            }

            DB::commit();

            log_activity('contacts_imported', "{$imported} contacts imported from CSV");

            $message = "{$imported} contacts imported successfully.";
            if (!empty($errors)) {
                $message .= " " . count($errors) . " rows had errors.";
            }

            return redirect()
                ->route('contacts.index')
                ->with('success', $message)
                ->with('import_errors', $errors);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Quick update via AJAX
     */
    public function quickUpdate(Request $request, Contact $contact)
    {
        $field = $request->get('field');
        $value = $request->get('value');

        $allowedFields = ['status', 'owner_id', 'company_id', 'phone', 'email'];

        if (!in_array($field, $allowedFields)) {
            return response()->json(['error' => 'Field not allowed'], 422);
        }

        $contact->update([$field => $value]);

        log_activity('contact_quick_update', "Contact '{$contact->full_name}' field '{$field}' updated", $contact);

        return response()->json([
            'success' => true,
            'message' => 'Contact updated successfully',
            'contact' => $contact->fresh()
        ]);
    }

    private function exportContacts($contactIds)
    {
        return $this->export(new Request(['ids' => $contactIds]));
    }
}