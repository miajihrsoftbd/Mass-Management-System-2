<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        return view('admin.users', [
            'users' => User::with('member')->latest()->get(),
            'members' => Member::where('status', 'active')->orderBy('name')->get(),
            'availablePermissions' => User::availablePermissions(),
            'roleDefaults' => [
                'member' => User::defaultPermissionsForRole('member'),
                'manager' => User::defaultPermissionsForRole('manager'),
                'super_admin' => User::defaultPermissionsForRole('super_admin'),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validKeys = array_keys(User::availablePermissions());
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'username' => 'required|string|max:100|unique:users,username',
            'password' => 'required|string|min:8',
            'role' => 'required|in:super_admin,manager,member',
            'member_id' => 'nullable|exists:members,id',
            'permissions' => 'nullable|array',
            'permissions.*' => ['string', Rule::in($validKeys)],
        ]);

        $permissions = array_values($data['permissions'] ?? []);
        $data['password'] = Hash::make($data['password']);
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'username' => $data['username'],
            'password' => $data['password'],
            'role' => $data['role'],
            'member_id' => $data['member_id'] ?? null,
            'permissions' => $permissions,
            'status' => 'active',
        ]);

        $this->log('created', $user, null, $user->only(['name', 'email', 'username', 'role', 'member_id', 'permissions']));
        return back()->with('success', 'User account created successfully.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validKeys = array_keys(User::availablePermissions());
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'username' => ['required', 'string', 'max:100', Rule::unique('users', 'username')->ignore($user->id)],
            'role' => 'required|in:super_admin,manager,member',
            'member_id' => 'nullable|exists:members,id',
            'password' => 'nullable|string|min:8',
            'permissions' => 'nullable|array',
            'permissions.*' => ['string', Rule::in($validKeys)],
        ]);

        if ($user->is(auth()->user()) && $data['role'] !== 'super_admin') {
            return back()->withErrors(['user' => 'You cannot remove your own Super Admin role.']);
        }

        $old = $user->only(['name', 'email', 'username', 'role', 'member_id', 'permissions']);
        $updates = [
            'name' => $data['name'],
            'email' => $data['email'],
            'username' => $data['username'],
            'role' => $data['role'],
            'member_id' => $data['member_id'] ?? null,
            'permissions' => array_values($data['permissions'] ?? []),
        ];

        if (! empty($data['password'])) {
            $updates['password'] = Hash::make($data['password']);
        }

        $user->update($updates);
        $this->log('updated', $user, $old, $user->only(['name', 'email', 'username', 'role', 'member_id', 'permissions']));

        return back()->with('success', 'User account updated successfully.');
    }

    public function toggle(User $user): RedirectResponse
    {
        if ($user->is(auth()->user())) {
            return back()->withErrors(['user' => 'You cannot deactivate your own account.']);
        }
        $old = $user->status;
        $user->update(['status' => $old === 'active' ? 'inactive' : 'active']);
        $this->log('status_changed', $user, ['status' => $old], ['status' => $user->status]);
        return back()->with('success', 'User status updated.');
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['password' => 'required|string|min:8']);
        $user->update(['password' => Hash::make($data['password'])]);
        $this->log('password_reset', $user);
        return back()->with('success', 'Password reset successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->is(auth()->user())) {
            return back()->withErrors(['user' => 'You cannot delete your own account.']);
        }
        $old = $user->only(['name', 'email', 'username', 'role']);
        $userId = $user->id;
        $user->delete();
        ActivityLog::create(['user_id' => auth()->id(), 'action' => 'deleted', 'subject_type' => User::class, 'subject_id' => $userId, 'old_values' => $old, 'ip_address' => request()->ip()]);
        return back()->with('success', 'User account deleted.');
    }

    private function log(string $action, User $subject, ?array $old = null, ?array $new = null): void
    {
        ActivityLog::create(['user_id' => auth()->id(), 'action' => $action, 'subject_type' => User::class, 'subject_id' => $subject->id, 'old_values' => $old, 'new_values' => $new, 'ip_address' => request()->ip()]);
    }
}
