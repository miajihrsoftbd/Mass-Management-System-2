<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Role &amp; Permissions</title>
    <link rel="stylesheet" href="{{ asset('css/mess.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard-modules.css') }}">
    <style>
        .roles-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:20px}
        .role-card{padding:20px}
        .role-card h2{margin:0 0 6px;font-size:16px}
        .role-card p{margin:0 0 12px;color:var(--muted);font-size:12px;line-height:1.45}
        .role-perms{margin:0;padding-left:18px;display:grid;gap:6px;font-size:12px}
        .role-assign-card{padding:24px}
        .role-assign-card h2{margin:0 0 14px;font-size:16px}
        .role-form{display:flex;gap:8px;align-items:center}
        @media(max-width:980px){.roles-grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="main modules-main">
    <header class="topbar">
        <div>
            <span class="crumb">Administration</span>
            <h1>Role &amp; Permissions</h1>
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

    <section class="roles-grid">
        @foreach($rolePermissions as $key => $info)
            <article class="card role-card">
                <h2>{{ $info['label'] }}</h2>
                <p>{{ $info['summary'] }}</p>
                <ul class="role-perms">
                    @foreach($info['permissions'] as $perm)
                        <li>{{ $perm }}</li>
                    @endforeach
                </ul>
            </article>
        @endforeach
    </section>

    <section class="card role-assign-card">
        <h2>Assign User Roles</h2>
        <div class="table-scroll">
            <table class="module-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Linked Member</th>
                        <th>Current Role</th>
                        <th>Change Role</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->member?->name ?: '—' }}</td>
                            <td>{{ str_replace('_', ' ', ucwords($user->role, '_')) }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.roles.update', $user) }}" class="role-form">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" aria-label="Role for {{ $user->name }}">
                                        <option value="member" @selected($user->role === 'member')>Member</option>
                                        <option value="manager" @selected($user->role === 'manager')>Monthly Manager</option>
                                        <option value="super_admin" @selected($user->role === 'super_admin')>Super Admin</option>
                                    </select>
                                    <button class="button button-light" type="submit">Update</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
