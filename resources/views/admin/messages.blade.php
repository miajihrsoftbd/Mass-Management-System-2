<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Messages</title>
    <link rel="stylesheet" href="{{ asset('css/mess.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard-modules.css') }}">
    <style>
        .msg-form-card{padding:24px;margin-bottom:20px}
        .msg-form-card h2,.msg-list-card h2{margin:0 0 6px;font-size:16px}
        .msg-sub{margin:0 0 14px;color:var(--muted);font-size:12px}
        .msg-form{display:grid;gap:12px}
        .msg-form textarea{min-height:96px;padding:10px 12px;border:1px solid var(--line);border-radius:8px;font:inherit;resize:vertical}
        .msg-list-card{padding:24px;margin-bottom:20px}
        .msg-entry{padding:16px 0;border-bottom:1px solid #eee}
        .msg-entry:last-child{border-bottom:0;padding-bottom:0}
        .msg-entry-head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap}
        .msg-entry-title{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
        .msg-badge{display:inline-block;padding:3px 9px;border-radius:999px;font-size:11px;font-weight:600;background:#eef1ff;color:#4a58d0}
        .msg-entry-actions{display:flex;gap:8px;align-items:center}
        .msg-entry-body{margin:8px 0 6px;line-height:1.5}
        .msg-entry-meta{color:var(--muted);font-size:12px}
        .msg-edit-form{margin-top:12px;padding:14px;background:#faf8f5;border:1px solid #ece8e2;border-radius:10px;display:grid;gap:10px}
        .msg-edit-form[hidden]{display:none}
        .msg-edit-form textarea{min-height:80px;padding:8px 10px;border:1px solid var(--line);border-radius:7px;font:inherit;resize:vertical}
        .msg-edit-actions{display:flex;gap:8px;justify-content:flex-end}
        .danger-button{background:#e24c4b;color:#fff}
        .danger-button:hover{background:#c93b3a}
    </style>
</head>
<body>
@include('partials.sidebar')
<main class="main modules-main">
    <header class="topbar">
        <div>
            <span class="crumb">Communication</span>
            <h1>Messages</h1>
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

    @if(in_array(auth()->user()->role, ['super_admin', 'manager'], true))
        <section class="card msg-form-card">
            <h2>Manager's Message</h2>
            <p class="msg-sub">Post a message or update from the monthly manager.</p>
            <form method="POST" action="{{ route('admin.notices.store') }}" class="msg-form">
                @csrf
                <input type="hidden" name="section" value="manager_message">
                <input name="title" placeholder="Message subject" required>
                <textarea name="description" placeholder="Write manager's message..." required></textarea>
                <button class="button" type="submit">Publish Manager Message</button>
            </form>
        </section>
    @endif

    <section class="card msg-list-card">
        <h2>Manager's Messages</h2>
        @forelse($managerMessages as $item)
            <article class="msg-entry" id="msg-item-{{ $item->id }}">
                <div class="msg-entry-head">
                    <div class="msg-entry-title">
                        <span class="msg-badge">Manager Message</span>
                        <b>{{ $item->title }}</b>
                    </div>
                    @if(in_array(auth()->user()->role, ['super_admin', 'manager'], true))
                        <div class="msg-entry-actions">
                            <button type="button" class="button button-light" onclick="toggleMsgEdit({{ $item->id }})">Edit</button>
                            <form method="POST" action="{{ route('admin.notices.destroy', $item) }}" onsubmit="return confirm('Delete this message?')" style="margin:0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button danger-button">Delete</button>
                            </form>
                        </div>
                    @endif
                </div>
                <p class="msg-entry-body">{{ $item->description }}</p>
                <small class="msg-entry-meta">{{ $item->publisher_name }} · {{ $item->published_at->format('d M Y H:i') }}</small>

                @if(in_array(auth()->user()->role, ['super_admin', 'manager'], true))
                    <form method="POST" action="{{ route('admin.notices.update', $item) }}" class="msg-edit-form" id="msg-edit-{{ $item->id }}" hidden>
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="type" value="manager_message">
                        <input name="title" value="{{ $item->title }}" placeholder="Subject" required>
                        <textarea name="description" placeholder="Message" required>{{ $item->description }}</textarea>
                        <div class="msg-edit-actions">
                            <button type="button" class="button button-light" onclick="toggleMsgEdit({{ $item->id }})">Cancel</button>
                            <button type="submit" class="button">Update</button>
                        </div>
                    </form>
                @endif
            </article>
        @empty
            <p>No manager messages yet.</p>
        @endforelse
    </section>

    @if($messages->isNotEmpty())
        <section class="card msg-list-card">
            <h2>Other Messages</h2>
            @foreach($messages as $message)
                <article class="msg-entry">
                    <b>{{ $message->title }}</b>
                    <p class="msg-entry-body">{{ $message->body }}</p>
                    <small class="msg-entry-meta">{{ $message->created_at->format('d M Y H:i') }}</small>
                </article>
            @endforeach
        </section>
    @endif
</main>
<script>
function toggleMsgEdit(id) {
    const form = document.getElementById('msg-edit-' + id);
    if (!form) return;
    form.hidden = !form.hidden;
}
</script>
</body>
</html>
