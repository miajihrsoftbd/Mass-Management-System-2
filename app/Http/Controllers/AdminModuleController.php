<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Message;
use App\Models\Notice;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminModuleController extends Controller
{
    public function logs(): View { return view('admin.logs', ['logs' => ActivityLog::latest()->with('user')->paginate(30)]); }

    public function roles(): View
    {
        $rolePermissions = [
            'super_admin' => [
                'label' => 'Super Admin',
                'summary' => 'Full system access across all modules and administration.',
                'permissions' => ['User & Role Management', 'System Settings & Activity Logs', 'Notice, Event & Manager Messages', 'Financial Management (Bua Bill, Expenses, Due)', 'Members, Daily Meals, Bazar & Reports'],
            ],
            'manager' => [
                'label' => 'Monthly Manager',
                'summary' => 'Manages day-to-day mess operations, finances, meals, and notices.',
                'permissions' => ['Notice, Event & Manager Messages', 'Financial Management (Bua Bill, Expenses, Due)', 'Daily Meal & Bazar Management', 'Member Management & Monthly Reports', 'View Messages'],
            ],
            'member' => [
                'label' => 'Member',
                'summary' => 'Personal dashboard access to view meals, deposits, dues, and notices.',
                'permissions' => ['Member Dashboard', 'View Personal Meals & Balance', 'View Notices, Events & Messages'],
            ],
        ];

        return view('admin.roles', [
            'users' => User::with('member')->orderBy('name')->get(),
            'rolePermissions' => $rolePermissions,
        ]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['role' => 'required|in:super_admin,manager,member']);
        abort_if($user->is(auth()->user()) && $data['role'] !== 'super_admin', 422, 'You cannot remove your own Super Admin role.');

        $oldRole = $user->role;
        $user->update(['role' => $data['role']]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'role_updated',
            'subject_type' => User::class,
            'subject_id' => $user->id,
            'old_values' => ['role' => $oldRole],
            'new_values' => ['role' => $data['role']],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Updated {$user->name}'s role to " . str_replace('_', ' ', ucwords($data['role'], '_')) . '.');
    }

    public function settings(): View
    {
        $stored = SystemSetting::pluck('value', 'key')->toArray();
        $branding = SystemSetting::branding();

        $settings = [
            'mess_name' => $branding['mess_name'],
            'brand_label' => $branding['brand_label'],
            'app_version' => $branding['app_version'],
            'copyright_text' => $branding['copyright_text'],
            'logo_url' => $branding['logo_url'],
            'favicon_url' => $branding['favicon_url'],
            'currency_symbol' => $stored['currency_symbol'] ?? '৳',
            'contact_phone' => $stored['contact_phone'] ?? '',
            'address' => $stored['address'] ?? '',
        ];

        return view('admin.settings', ['settings' => $settings]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'mess_name' => 'required|string|max:120',
            'brand_label' => 'required|string|max:120',
            'app_version' => 'required|string|max:80',
            'copyright_text' => 'required|string|max:160',
            'currency_symbol' => 'required|string|max:10',
            'contact_phone' => 'nullable|string|max:40',
            'address' => 'nullable|string|max:255',
            'logo' => 'nullable|file|mimes:jpg,jpeg,png,gif,webp,svg,bmp,ico,avif|max:5120',
            'favicon' => 'nullable|file|mimes:ico,png,jpg,jpeg,gif,webp,svg,bmp,avif|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $oldLogo = SystemSetting::getValue('logo_path');
            if ($oldLogo) {
                if (str_starts_with($oldLogo, 'assets/branding/') && is_file(public_path($oldLogo))) {
                    @unlink(public_path($oldLogo));
                } elseif (Storage::disk('public')->exists($oldLogo)) {
                    Storage::disk('public')->delete($oldLogo);
                }
            }

            $file = $request->file('logo');
            $dir = public_path('assets/branding');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'png');
            $filename = 'logo-' . time() . '.' . $ext;
            $file->move($dir, $filename);
            SystemSetting::setValue('logo_path', 'assets/branding/' . $filename);
        }

        if ($request->hasFile('favicon')) {
            $oldFavicon = SystemSetting::getValue('favicon_path');
            if ($oldFavicon) {
                if (str_starts_with($oldFavicon, 'assets/branding/') && is_file(public_path($oldFavicon))) {
                    @unlink(public_path($oldFavicon));
                } elseif (Storage::disk('public')->exists($oldFavicon)) {
                    Storage::disk('public')->delete($oldFavicon);
                }
            }

            $file = $request->file('favicon');
            $dir = public_path('assets/branding');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'png');
            $filename = 'favicon-' . time() . '.' . $ext;
            $file->move($dir, $filename);
            SystemSetting::setValue('favicon_path', 'assets/branding/' . $filename);
        }

        unset($data['logo'], $data['favicon']);

        foreach ($data as $key => $value) {
            SystemSetting::setValue($key, $value !== null ? (string) $value : '');
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated_settings',
            'subject_type' => SystemSetting::class,
            'new_values' => $data,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'System settings saved successfully.');
    }
    public function messages(): View
    {
        return view('admin.messages', [
            'messages' => Message::latest()->paginate(30),
            'managerMessages' => Notice::where('type', 'manager_message')->latest('published_at')->get(),
        ]);
    }

    public function notices(): View
    {
        return view('admin.notices', [
            'notices' => Notice::whereIn('type', ['notice', 'event'])->latest('published_at')->get(),
        ]);
    }
    public function storeNotice(Request $request): RedirectResponse
    {
        $isManagerMessage = $request->input('section') === 'manager_message';
        $data = $request->validate([
            'type' => $isManagerMessage ? 'nullable|in:manager_message' : 'required|in:notice,event',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'event_at' => 'nullable|date',
        ]);

        $type = $isManagerMessage ? 'manager_message' : $data['type'];
        $publisherRole = $isManagerMessage ? 'manager' : 'super_admin';

        Notice::create([
            'type' => $type,
            'title' => $data['title'],
            'description' => $data['description'],
            'event_at' => $isManagerMessage ? null : ($data['event_at'] ?? null),
            'publisher_id' => auth()->id(),
            'publisher_role' => $publisherRole,
            'publisher_name' => auth()->user()->name,
            'published_at' => now(),
        ]);

        ActivityLog::create(['user_id' => auth()->id(), 'action' => 'published_notice', 'subject_type' => Notice::class, 'new_values' => ['type' => $type, 'title' => $data['title']], 'ip_address' => $request->ip()]);

        return back()->with('success', $isManagerMessage ? 'Manager message published successfully.' : 'Notice published successfully.');
    }

    public function updateNotice(Request $request, Notice $notice): RedirectResponse
    {
        $data = $request->validate([
            'type' => 'required|in:notice,event,manager_message',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'event_at' => 'nullable|date',
        ]);

        $old = $notice->only(['type', 'title', 'description', 'event_at']);
        $notice->update([
            'type' => $data['type'],
            'title' => $data['title'],
            'description' => $data['description'],
            'event_at' => $data['type'] === 'manager_message' ? null : ($data['event_at'] ?? null),
            'publisher_role' => $data['type'] === 'manager_message' ? 'manager' : 'super_admin',
        ]);

        ActivityLog::create(['user_id' => auth()->id(), 'action' => 'updated_notice', 'subject_type' => Notice::class, 'subject_id' => $notice->id, 'old_values' => $old, 'new_values' => $data, 'ip_address' => $request->ip()]);

        return back()->with('success', 'Updated successfully.');
    }

    public function destroyNotice(Request $request, Notice $notice): RedirectResponse
    {
        $old = $notice->only(['type', 'title', 'description']);
        $noticeId = $notice->id;
        $notice->delete();

        ActivityLog::create(['user_id' => auth()->id(), 'action' => 'deleted_notice', 'subject_type' => Notice::class, 'subject_id' => $noticeId, 'old_values' => $old, 'ip_address' => $request->ip()]);

        return back()->with('success', 'Deleted successfully.');
    }
}
