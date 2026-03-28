<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Contact;
use App\Models\Company;
use App\Models\Deal;
use App\Models\Lead;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Note::with(['creator', 'noteable']);

        if ($search = $request->get('search')) {
            $query->search($search);
        }
        if ($type = $request->get('type')) {
            $query->byType($type);
        }
        if ($request->get('pinned') === '1') {
            $query->pinned();
        }
        if ($createdBy = $request->get('created_by')) {
            $query->byCreator($createdBy);
        }

        $notes = $query->latest()->paginate(20)->withQueryString();

        $typeOptions = ['general', 'call_log', 'meeting_note', 'email_log', 'internal'];

        return view('notes.index', compact('notes', 'typeOptions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'body' => 'required|string|max:10000',
            'type' => 'nullable|in:general,call_log,meeting_note,email_log,internal',
            'is_pinned' => 'nullable|boolean',
            'noteable_type' => 'nullable|in:contact,company,deal,lead',
            'noteable_id' => 'nullable|integer',
        ]);

        $data = $request->only(['title', 'body', 'type', 'is_pinned']);
        $data['created_by'] = auth()->id();
        $data['type'] = $data['type'] ?? 'general';

        // Handle polymorphic relation
        if ($request->filled('noteable_type') && $request->filled('noteable_id')) {
            $typeMap = [
                'contact' => Contact::class,
                'company' => Company::class,
                'deal' => Deal::class,
                'lead' => Lead::class,
            ];
            $data['noteable_type'] = $typeMap[$request->noteable_type] ?? null;
            $data['noteable_id'] = $request->noteable_id;
        }

        $note = Note::create($data);

        // Log activity on parent
        if ($note->noteable) {
            $modelName = class_basename($note->noteable);
            log_activity('note_added', "Note added to {$modelName}", $note->noteable);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Note added successfully!',
                'note' => $note->load('creator'),
            ]);
        }

        return back()->with('success', 'Note added successfully!');
    }

    public function show(Note $note)
    {
        $note->load(['creator', 'noteable']);
        return view('notes.show', compact('note'));
    }

    public function update(Request $request, Note $note)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'body' => 'required|string|max:10000',
            'type' => 'nullable|in:general,call_log,meeting_note,email_log,internal',
            'is_pinned' => 'nullable|boolean',
        ]);

        $note->update($request->only(['title', 'body', 'type', 'is_pinned']));

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Note updated successfully!',
                'note' => $note->fresh()->load('creator'),
            ]);
        }

        return back()->with('success', 'Note updated successfully!');
    }

    public function destroy(Note $note)
    {
        $note->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Note deleted.']);
        }

        return back()->with('success', 'Note deleted successfully!');
    }

    /**
     * Toggle pin status (AJAX)
     */
    public function togglePin(Note $note)
    {
        $note->togglePin();

        return response()->json([
            'success' => true,
            'is_pinned' => $note->is_pinned,
            'message' => $note->is_pinned ? 'Note pinned.' : 'Note unpinned.',
        ]);
    }
}