<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        return view('admin.users', ['users' => User::with('member')->latest()->get(), 'members' => Member::where('status', 'active')->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => 'required|string|max:255', 'email' => 'required|email|unique:users,email', 'username' => 'required|string|max:100|unique:users,username', 'password' => 'required|string|min:8', 'role' => 'required|in:super_admin,manager,member', 'member_id' => 'nullable|exists:members,id']);
        $data['password'] = Hash::make($data['password']);
        $user = User::create($data + ['status' => 'active']);
        $this->log('created', $user, null, $user->only(['name', 'email', 'username', 'role', 'member_id']));
        return back()->with('success', 'User account created successfully.');
    }

    public function toggle(User $user): RedirectResponse
    {
        abort_if($user->is(auth()->user()), 422, 'You cannot deactivate your own account.');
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

    private function log(string $action, User $subject, ?array $old = null, ?array $new = null): void
    {
        ActivityLog::create(['user_id' => auth()->id(), 'action' => $action, 'subject_type' => User::class, 'subject_id' => $subject->id, 'old_values' => $old, 'new_values' => $new, 'ip_address' => request()->ip()]);
    }
}
