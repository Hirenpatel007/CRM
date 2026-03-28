<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use App\Models\Tag;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * General settings page
     */
    public function index()
    {
        $settings = Setting::all()->groupBy('group');
        $tags = Tag::withCount(['contacts', 'companies', 'leads', 'deals'])->orderBy('name')->get();
        $emailTemplates = EmailTemplate::with('creator')->latest()->get();

        return view('settings.index', compact('settings', 'tags', 'emailTemplates'));
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        $request->validate([
            'settings' => 'required|array',
        ]);

        foreach ($request->settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        log_activity('settings_updated', 'System settings were updated');

        return back()->with('success', 'Settings updated successfully!');
    }

    /**
     * Profile settings
     */
    public function profile()
    {
        $user = auth()->user();
        return view('settings.profile', compact('user'));
    }

    /**
     * Update profile
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:500',
            'department' => 'nullable|string|max:100',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('users/avatars', 'public');
        }

        $user->update($data);

        log_activity('profile_updated', 'Profile updated');

        return back()->with('success', 'Profile updated successfully!');
    }

    /**
     * Change password
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        log_activity('password_changed', 'Password changed');

        return back()->with('success', 'Password changed successfully!');
    }

    // ─── Tag Management ─────────────────────────────────────

    public function storeTag(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:tags,name',
            'color' => 'nullable|string|max:7',
        ]);

        Tag::create([
            'name' => $request->name,
            'color' => $request->color ?? '#3B82F6',
        ]);

        return back()->with('success', 'Tag created successfully!');
    }

    public function updateTag(Request $request, Tag $tag)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:tags,name,' . $tag->id,
            'color' => 'nullable|string|max:7',
        ]);

        $tag->update($request->only(['name', 'color']));

        return back()->with('success', 'Tag updated successfully!');
    }

    public function destroyTag(Tag $tag)
    {
        $tag->contacts()->detach();
        $tag->companies()->detach();
        $tag->leads()->detach();
        $tag->deals()->detach();
        $tag->delete();

        return back()->with('success', 'Tag deleted successfully!');
    }

    // ─── Email Template Management ──────────────────────────

    public function storeEmailTemplate(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'body' => 'required|string|max:10000',
            'category' => 'nullable|in:sales,follow_up,welcome,notification,other',
        ]);

        EmailTemplate::create([
            'name' => $request->name,
            'subject' => $request->subject,
            'body' => $request->body,
            'category' => $request->category ?? 'other',
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', 'Email template created!');
    }

    public function updateEmailTemplate(Request $request, EmailTemplate $emailTemplate)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'body' => 'required|string|max:10000',
            'category' => 'nullable|in:sales,follow_up,welcome,notification,other',
            'is_active' => 'nullable|boolean',
        ]);

        $emailTemplate->update($request->only(['name', 'subject', 'body', 'category', 'is_active']));

        return back()->with('success', 'Email template updated!');
    }

    public function destroyEmailTemplate(EmailTemplate $emailTemplate)
    {
        $emailTemplate->delete();
        return back()->with('success', 'Email template deleted!');
    }

    // ─── User Management (Admin only) ──────────────────────

    public function users()
    {
        $this->authorize('viewAny-users');

        $users = User::withCount(['contacts', 'assignedLeads', 'assignedDeals', 'assignedTasks'])
            ->orderBy('name')
            ->paginate(20);

        return view('settings.users', compact('users'));
    }

    public function updateUser(Request $request, User $user)
    {
        $this->authorize('admin');

        $request->validate([
            'role' => 'required|in:admin,manager,sales_rep,viewer',
            'is_active' => 'required|boolean',
        ]);

        $user->update($request->only(['role', 'is_active']));

        log_activity('user_updated', "User '{$user->name}' role/status updated");

        return back()->with('success', "User '{$user->name}' updated!");
    }
}