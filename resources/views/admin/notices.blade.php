<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Notice &amp; Events</title>
    <link rel="stylesheet" href="{{ asset('css/mess.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard-modules.css') }}">
    <style>
        .notice-form-card{padding:24px;margin-bottom:20px}
        .notice-form-card h2,.notice-list-card h2{margin:0 0 6px;font-size:16px}
        .notice-pane-sub{margin:0 0 14px;color:var(--muted);font-size:12px}
        .notice-form{display:grid;gap:12px}
        .notice-form textarea{min-height:96px;padding:10px 12px;border:1px solid var(--line);border-radius:8px;font:inherit;resize:vertical}
        .notice-list-card{padding:24px}
        .notice-entry{padding:16px 0;border-bottom:1px solid #eee}
        .notice-entry:last-child{border-bottom:0;padding-bottom:0}
        .notice-entry-head{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap}
        .notice-entry-title{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
        .notice-badge{display:inline-block;padding:3px 9px;border-radius:999px;font-size:11px;font-weight:600}
        .notice-badge.notice{background:#fff1e4;color:#d96b08}
        .notice-badge.event{background:#e7f6ef;color:#1b8d5c}
        .notice-entry-actions{display:flex;gap:8px;align-items:center}
        .notice-entry-body{margin:8px 0 6px;line-height:1.5}
        .notice-entry-meta{color:var(--muted);font-size:12px}
        .notice-edit-form{margin-top:12px;padding:14px;background:#faf8f5;border:1px solid #ece8e2;border-radius:10px;display:grid;gap:10px}
        .notice-edit-form[hidden]{display:none}
        .notice-edit-form textarea{min-height:80px;padding:8px 10px;border:1px solid var(--line);border-radius:7px;font:inherit;resize:vertical}
        .notice-edit-actions{display:flex;gap:8px;justify-content:flex-end}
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
            <h1>Notice &amp; Event Management</h1>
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
        <section class="card notice-form-card">
            <h2>Notice &amp; Event</h2>
            <p class="notice-pane-sub">Publish an official notice or upcoming event.</p>
            <form method="POST" action="{{ route('admin.notices.store') }}" class="notice-form">
                @csrf
                <input type="hidden" name="section" value="notice">
                <select name="type">
                    <option value="notice">Notice</option>
                    <option value="event">Event</option>
                </select>
                <input name="title" placeholder="Notice or event title" required>
                <textarea name="description" placeholder="Write notice or event details..." required></textarea>
                <input type="datetime-local" name="event_at" title="Optional event date &amp; time">
                <button class="button" type="submit">Publish Notice</button>
            </form>
        </section>
    @endif

    <section class="card notice-list-card">
        <h2>Published Notices &amp; Events</h2>
        @forelse($notices as $notice)
            <article class="notice-entry" id="notice-item-{{ $notice->id }}">
                <div class="notice-entry-head">
                    <div class="notice-entry-title">
                        <span class="notice-badge {{ $notice->type }}">{{ ucfirst($notice->type) }}</span>
                        <b>{{ $notice->title }}</b>
                    </div>
                    @if(in_array(auth()->user()->role, ['super_admin', 'manager'], true))
                        <div class="notice-entry-actions">
                            <button type="button" class="button button-light" onclick="toggleNoticeEdit({{ $notice->id }})">Edit</button>
                            <form method="POST" action="{{ route('admin.notices.destroy', $notice) }}" onsubmit="return confirm('Delete this notice?')" style="margin:0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button danger-button">Delete</button>
                            </form>
                        </div>
                    @endif
                </div>
                <p class="notice-entry-body">{{ $notice->description }}</p>
                <small class="notice-entry-meta">
                    {{ $notice->publisher_name }} · {{ $notice->published_at->format('d M Y H:i') }}
                    @if($notice->event_at)
                        · Event: {{ $notice->event_at->format('d M Y H:i') }}
                    @endif
                </small>

                @if(in_array(auth()->user()->role, ['super_admin', 'manager'], true))
                    <form method="POST" action="{{ route('admin.notices.update', $notice) }}" class="notice-edit-form" id="notice-edit-{{ $notice->id }}" hidden>
                        @csrf
                        @method('PATCH')
                        <select name="type" required>
                            <option value="notice" @selected($notice->type === 'notice')>Notice</option>
                            <option value="event" @selected($notice->type === 'event')>Event</option>
                        </select>
                        <input name="title" value="{{ $notice->title }}" placeholder="Title" required>
                        <textarea name="description" placeholder="Details" required>{{ $notice->description }}</textarea>
                        <input type="datetime-local" name="event_at" value="{{ $notice->event_at?->format('Y-m-d\TH:i') }}">
                        <div class="notice-edit-actions">
                            <button type="button" class="button button-light" onclick="toggleNoticeEdit({{ $notice->id }})">Cancel</button>
                            <button type="submit" class="button">Update</button>
                        </div>
                    </form>
                @endif
            </article>
        @empty
            <p>No notices published.</p>
        @endforelse
    </section>
</main>
<script>
function toggleNoticeEdit(id) {
    const form = document.getElementById('notice-edit-' + id);
    if (!form) return;
    form.hidden = !form.hidden;
}
</script>
</body>
</html>
