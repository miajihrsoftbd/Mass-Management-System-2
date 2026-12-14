<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>User Management</title>
    <link rel="stylesheet" href="{{ asset('css/mess.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard-modules.css') }}">
    <style>
        .user-card{padding:24px;margin-bottom:20px}
        .user-card h2{margin:0 0 6px;font-size:16px}
        .user-card-sub{margin:0 0 16px;color:var(--muted);font-size:12px}
        .user-form-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
        .user-field{display:grid;gap:6px}
        .user-field label{font-size:12px;font-weight:600;color:var(--ink)}
        .perm-box{margin-top:16px;padding:16px;background:#faf8f5;border:1px solid #ece8e2;border-radius:10px}
        .perm-box-head{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:10px;flex-wrap:wrap}
        .perm-box-head strong{font-size:13px;color:var(--ink)}
        .perm-quick{display:flex;gap:8px}
        .perm-quick button{padding:5px 10px;font-size:11px}
        .perm-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:8px 14px}
        .perm-item{display:flex;align-items:center;gap:8px;font-size:12px;color:var(--ink);cursor:pointer}
        .perm-item input[type="checkbox"]{width:15px;height:15px;accent-color:#ff8b22;cursor:pointer}
        .user-form-actions{margin-top:16px;display:flex;justify-content:flex-end;gap:8px}
        .user-sub{display:block;color:var(--muted);font-size:11px;margin-top:2px}
        .role-pill{display:inline-block;padding:3px 9px;border-radius:999px;font-size:11px;font-weight:600;background:#fff4ea;color:#d96b08}
        .role-pill.super_admin{background:#eef1ff;color:#4a58d0}
        .role-pill.manager{background:#e7f6ef;color:#1b8d5c}
        .status-pill{display:inline-block;padding:3px 9px;border-radius:999px;font-size:11px;font-weight:600}
        .status-pill.active{background:#e7f6ef;color:#1b8d5c}
        .status-pill.inactive{background:#fdeceb;color:#c93b3a}
        .perm-summary{display:flex;flex-wrap:wrap;gap:4px;max-width:260px}
        .perm-tag{display:inline-block;padding:2px 7px;border-radius:6px;background:#f4f2ee;color:#525266;font-size:10px;font-weight:600}
        .user-actions{display:flex;flex-wrap:wrap;gap:6px;align-items:center}
        .user-edit-row{background:#faf8f5}
        .user-edit-row[hidden]{display:none}
        .user-edit-panel{padding:16px}
        .danger-button{background:#e24c4b;color:#fff}
        .danger-button:hover{background:#c93b3a}
        @media(max-width:960px){.user-form-grid,.perm-grid{grid-template-columns:repeat(2,1fr)}}
        @media(max-width:640px){.user-form-grid,.perm-grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="main modules-main">
    <header class="topbar">
        <div>
            <span class="crumb">Administration</span>
            <h1>User Management &amp; Permissions</h1>
        </div>
    </header>

    @if(session('success'))
        <div class="member-alert success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="member-alert" style="background:#fff0ed;color:#bd4336;border:1px solid #f4c7bf;padding:12px 16px;border-radius:9px;margin-bottom:16px">
            {{ $errors->first() }}
        </div>
    @endif

    <section class="card user-card">
        <h2>Create User Account</h2>
        <p class="user-card-sub">Create a user, assign a role, and choose exactly which modules they can access.</p>
        <form method="POST" action="{{ route('admin.users.store') }}" id="create-user-form">
            @csrf
            <div class="user-form-grid">
                <div class="user-field">
                    <label for="u-name">Full Name</label>
                    <input id="u-name" name="name" value="{{ old('name') }}" placeholder="Full name" required>
                </div>
                <div class="user-field">
                    <label for="u-email">Email Address</label>
                    <input id="u-email" name="email" type="email" value="{{ old('email') }}" placeholder="Email" required>
                </div>
                <div class="user-field">
                    <label for="u-username">Username</label>
                    <input id="u-username" name="username" value="{{ old('username') }}" placeholder="Username" required>
                </div>
                <div class="user-field">
                    <label for="u-password">Password</label>
                    <input id="u-password" name="password" type="password" minlength="8" placeholder="Password (8+ chars)" required>
                </div>
                <div class="user-field">
                    <label for="u-role">Role</label>
                    <select id="u-role" name="role" required>
                        <option value="member" @selected(old('role', 'member') === 'member')>Member</option>
                        <option value="manager" @selected(old('role') === 'manager')>Monthly Manager</option>
                        <option value="super_admin" @selected(old('role') === 'super_admin')>Super Admin</option>
                    </select>
                </div>
                <div class="user-field">
                    <label for="u-member">Assign Member (Optional)</label>
                    <select id="u-member" name="member_id">
                        <option value="">Not linked</option>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}" @selected((string) old('member_id') === (string) $member->id)>{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="perm-box">
                <div class="perm-box-head">
                    <strong>Permissions</strong>
                    <div class="perm-quick">
                        <button type="button" class="button button-light" onclick="setCreatePerms(true)">Select All</button>
                        <button type="button" class="button button-light" onclick="setCreatePerms(false)">Clear All</button>
                    </div>
                </div>
                @php($oldPerms = old('permissions', $roleDefaults[old('role', 'member')] ?? []))
                <div class="perm-grid" id="create-perm-grid">
                    @foreach($availablePermissions as $permKey => $permLabel)
                        <label class="perm-item">
                            <input type="checkbox" name="permissions[]" value="{{ $permKey }}" @checked(in_array($permKey, $oldPerms, true))>
                            <span>{{ $permLabel }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="user-form-actions">
                <button class="button" type="submit">Create Account</button>
            </div>
        </form>
    </section>

    <section class="card user-card">
        <h2>Accounts</h2>
        <p class="user-card-sub">Edit user details, update role &amp; permissions, activate/deactivate, or delete accounts.</p>
        <div class="table-scroll">
            <table class="module-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Member</th>
                        <th>Role</th>
                        <th>Permissions</th>
                        <th>Status</th>
                        <th>Last Login</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        @php($userPerms = is_array($user->permissions) ? $user->permissions : ($roleDefaults[$user->role] ?? []))
                        <tr>
                            <td>
                                <strong>{{ $user->name }}</strong>
                                <span class="user-sub">{{ $user->email }}</span>
                            </td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->member?->name ?: '—' }}</td>
                            <td>
                                <span class="role-pill {{ $user->role }}">
                                    {{ str_replace('_', ' ', ucwords($user->role, '_')) }}
                                </span>
                            </td>
                            <td>
                                <div class="perm-summary">
                                    @forelse(array_slice($userPerms, 0, 3) as $pKey)
                                        <span class="perm-tag">{{ $availablePermissions[$pKey] ?? $pKey }}</span>
                                    @empty
                                        <span class="user-sub">None</span>
                                    @endforelse
                                    @if(count($userPerms) > 3)
                                        <span class="perm-tag">+{{ count($userPerms) - 3 }} more</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="status-pill {{ $user->status }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                            <td>{{ $user->last_login_at ? \Illuminate\Support\Carbon::parse($user->last_login_at)->format('d M Y H:i') : 'Never' }}</td>
                            <td>
                                <div class="user-actions">
                                    <button type="button" class="button button-light" onclick="toggleUserEdit({{ $user->id }})">Edit</button>
                                    @if(! $user->is(auth()->user()))
                                        <form method="POST" action="{{ route('admin.users.toggle', $user) }}" style="margin:0">
                                            @csrf
                                            @method('PATCH')
                                            <button class="button button-light" type="submit">
                                                {{ $user->status === 'active' ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete user {{ $user->name }}?')" style="margin:0">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button danger-button" type="submit">Delete</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        <tr class="user-edit-row" id="user-edit-{{ $user->id }}" hidden>
                            <td colspan="8">
                                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="user-edit-panel">
                                    @csrf
                                    @method('PATCH')
                                    <div class="user-form-grid">
                                        <div class="user-field">
                                            <label>Full Name</label>
                                            <input name="name" value="{{ $user->name }}" required>
                                        </div>
                                        <div class="user-field">
                                            <label>Email Address</label>
                                            <input name="email" type="email" value="{{ $user->email }}" required>
                                        </div>
                                        <div class="user-field">
                                            <label>Username</label>
                                            <input name="username" value="{{ $user->username }}" required>
                                        </div>
                                        <div class="user-field">
                                            <label>New Password (Optional)</label>
                                            <input name="password" type="password" minlength="8" placeholder="Leave blank to keep current">
                                        </div>
                                        <div class="user-field">
                                            <label>Role</label>
                                            <select name="role" onchange="applyRoleDefaults(this, 'edit-perm-grid-{{ $user->id }}')" required>
                                                <option value="member" @selected($user->role === 'member')>Member</option>
                                                <option value="manager" @selected($user->role === 'manager')>Monthly Manager</option>
                                                <option value="super_admin" @selected($user->role === 'super_admin')>Super Admin</option>
                                            </select>
                                        </div>
                                        <div class="user-field">
                                            <label>Assign Member</label>
                                            <select name="member_id">
                                                <option value="">Not linked</option>
                                                @foreach($members as $member)
                                                    <option value="{{ $member->id }}" @selected((string) $user->member_id === (string) $member->id)>{{ $member->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="perm-box">
                                        <div class="perm-box-head">
                                            <strong>Permissions for {{ $user->name }}</strong>
                                        </div>
                                        <div class="perm-grid" id="edit-perm-grid-{{ $user->id }}">
                                            @foreach($availablePermissions as $permKey => $permLabel)
                                                <label class="perm-item">
                                                    <input type="checkbox" name="permissions[]" value="{{ $permKey }}" @checked(in_array($permKey, $userPerms, true))>
                                                    <span>{{ $permLabel }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="user-form-actions">
                                        <button type="button" class="button button-light" onclick="toggleUserEdit({{ $user->id }})">Cancel</button>
                                        <button type="submit" class="button">Update User</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8">No user accounts found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</main>
<script>
const roleDefaults = @json($roleDefaults);
function applyRoleDefaults(selectEl, gridId) {
    const defaults = roleDefaults[selectEl.value] || [];
    document.querySelectorAll('#' + gridId + ' input[type="checkbox"]').forEach(cb => {
        cb.checked = defaults.includes(cb.value);
    });
}
const createRoleSelect = document.getElementById('u-role');
if (createRoleSelect) {
    createRoleSelect.addEventListener('change', () => applyRoleDefaults(createRoleSelect, 'create-perm-grid'));
}
function setCreatePerms(checked) {
    document.querySelectorAll('#create-perm-grid input[type="checkbox"]').forEach(cb => {
        cb.checked = checked;
    });
}
function toggleUserEdit(id) {
    const row = document.getElementById('user-edit-' + id);
    if (!row) return;
    row.hidden = !row.hidden;
}
</script>
</body>
</html>
