<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MessMate · Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/mess.css') }}">
    <link rel="stylesheet" href="{{ asset('css/elegant-demo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard-modules.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard-emphasis.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sidebar-collapse.css') }}">
</head>
<body>
@include('partials.sidebar', ['activeMenu' => 'dashboard'])

<main class="main modules-main">
    <header class="topbar"><div><span class="crumb">Dashboard</span></div><div class="top-actions"><div class="search">⌕ <input id="member-search" type="search" placeholder="Search members..." aria-label="Search members"></div><div class="top-date"><b>{{ now()->format('D, d M Y') }}</b><span>{{ $runningMonth?->name ?? $monthStart->format('F Y') }}</span><time class="live-clock"><i></i><b id="live-time">--:--:--</b></time></div><div class="top-manager"><img src="{{ $manager?->profile_photo ? asset('storage/'.$manager->profile_photo) : asset('assets/profile.jpg') }}" alt="{{ $manager?->name ?? 'Manager' }}"><div><small>CURRENT MANAGER</small><b>{{ $manager?->name ?? 'Manager not assigned' }}</b></div></div></div></header>
    @if(session('success'))<div class="toast">✓ {{ session('success') }}</div>@endif
    @if($errors->any())<div class="form-error" role="alert">{{ $errors->first() }}</div>@endif

    <section id="financial-summary" class="module-section"><div class="finance-summary-layout"><div class="finance-summary-main"><div class="section-title"><div><h2>Financial Summary</h2><p>Running month · {{ $monthStart->format('d M') }} – {{ $monthEnd->format('d M Y') }}</p></div><article class="metric-card summary-rate-card"><small>Current Meal Rate</small><strong>৳ {{ number_format($mealRate, 2) }}</strong></article></div>
        <div class="finance-cards">
            <article class="metric-card"><span class="metric-icon deposit-icon">৳</span><small>Total Member Deposit</small><strong>৳ {{ number_format($totalDeposit, 2) }}</strong></article>
            <article class="metric-card"><span class="metric-icon meal-cost-icon">▦</span><small>Total Meal Cost</small><strong>৳ {{ number_format($totalMealCost, 2) }}</strong></article>
            <article class="metric-card"><span class="metric-icon bazar-cost-icon">🛒</span><small>Total Bazar Cost</small><strong>৳ {{ number_format($totalBazar, 2) }}</strong></article>
            <article class="metric-card"><span class="metric-icon balance-icon">◉</span><small>Total Available Balance</small><strong class="{{ $availableBalance < 0 ? 'negative' : '' }}">৳ {{ number_format($availableBalance, 2) }}</strong></article>
        </div>
        </div></div>
    </section>

    <div class="dashboard-content-layout">
    <div class="dashboard-content-main">
        <section id="meal-menu" class="module-card card">
            <div class="module-card-head"><div><span class="eyebrow">MEAL PLAN</span><h2>Meal Menu & Schedule</h2></div></div>
            <div class="menu-highlights">
                @foreach([['Today’s Dinner', $todayDinner], ['Tomorrow’s Lunch', $tomorrowLunch], ['Tomorrow’s Dinner', $tomorrowDinner]] as [$label, $menu])
                    <article class="menu-highlight"><span>{{ $label }}</span><b>{{ $menu?->menu ?? 'Menu not published yet' }}</b>@if($menu?->serving_time)<small>Serving {{ \Illuminate\Support\Carbon::parse($menu->serving_time)->format('g:i A') }}</small>@endif</article>
                @endforeach
            </div>
            <div class="upcoming-head"><h3>Upcoming Meal Schedule</h3><span>Next 7 days</span></div>
            @php($upcomingMeals = $mealSchedules->filter(fn ($schedule) => $schedule->scheduled_for->gt(today()->addDay())) )
            @forelse($upcomingMeals as $schedule)<div class="schedule-row"><time>{{ $schedule->scheduled_for->format('D, d M') }}</time><b>{{ $schedule->meal_type }}</b><span>{{ $schedule->menu }}</span>@if($schedule->serving_time)<small>{{ \Illuminate\Support\Carbon::parse($schedule->serving_time)->format('g:i A') }}</small>@endif</div>@empty<p class="empty-state compact-empty">No upcoming meals are scheduled.</p>@endforelse
        </section>

        <section id="today-bazar" class="module-card card">
            <div class="module-card-head"><div><span class="eyebrow">{{ now()->format('d M Y') }}</span><h2>Today's Bazar</h2></div><span class="card-total">৳ {{ number_format($todayBazarCost, 2) }}</span></div>
            @if($todayBazar->isNotEmpty())
                <div class="bazar-meta"><span><small>Buyer(s)</small><b>{{ $todayBazarBuyers->join(', ') ?: 'Not recorded' }}</b></span><span><small>Bazar date</small><b>{{ now()->format('d M Y') }}</b></span></div>
                <div class="table-scroll"><table class="module-table"><thead><tr><th>Item</th><th>Quantity</th><th>Unit price</th><th>Total</th><th>Buyer</th></tr></thead><tbody>@foreach($todayBazar as $item)<tr><td>{{ $item->item_name }}</td><td>{{ number_format($item->quantity, 2) }}</td><td>৳ {{ number_format($item->unit_price, 2) }}</td><td><b>৳ {{ number_format($item->total_price, 2) }}</b></td><td>{{ $item->purchaser }}</td></tr>@endforeach</tbody></table></div>
            @else<p class="empty-state">No bazar entries have been recorded for today.</p>@endif
        </section>

    </div>
    <div class="dashboard-content-aside">
    <section id="notices" class="notice-grid notice-stack">
        <article class="module-card card notice-card">
            @if($latestNotice)
                <div class="notice-item"><div class="publisher"><img src="{{ $latestNotice->publisher_photo ? asset('storage/'.$latestNotice->publisher_photo) : asset('assets/profile.jpg') }}" alt="{{ $latestNotice->publisher_name }}"><div><b>{{ $latestNotice->publisher_name }}</b><small>{{ $latestNotice->published_at->format('d M Y · g:i A') }}</small></div><span class="notice-type">Notice</span></div><h3>{{ $latestNotice->title }}</h3><p>{{ $latestNotice->description }}</p></div>
            @else
                <p class="empty-state">No notice published yet.</p>
            @endif
        </article>
        <article class="module-card card notice-card">
            @if($latestManagerMessage)
                <div class="notice-item"><div class="publisher"><img src="{{ $latestManagerMessage->publisher_photo ? asset('storage/'.$latestManagerMessage->publisher_photo) : asset('assets/profile.jpg') }}" alt="{{ $latestManagerMessage->publisher_name }}"><div><b>{{ $latestManagerMessage->publisher_name }}</b><small>{{ $latestManagerMessage->published_at->format('d M Y · g:i A') }}</small></div><span class="notice-type">Manager's Message</span></div><h3>{{ $latestManagerMessage->title }}</h3><p>{{ $latestManagerMessage->description }}</p></div>
            @else
                <p class="empty-state">No manager's message published yet.</p>
            @endif
        </article>
        <article class="module-card card notice-card">
            @if($latestEvent)
                <div class="notice-item"><div class="publisher"><img src="{{ $latestEvent->publisher_photo ? asset('storage/'.$latestEvent->publisher_photo) : asset('assets/profile.jpg') }}" alt="{{ $latestEvent->publisher_name }}"><div><b>{{ $latestEvent->publisher_name }}</b><small>{{ $latestEvent->published_at->format('d M Y · g:i A') }}</small></div><span class="notice-type">Event</span></div><h3>{{ $latestEvent->title }}</h3><p>{{ $latestEvent->description }}</p>@if($latestEvent->event_at)<div class="event-date">Event date · {{ $latestEvent->event_at->format('d M Y · g:i A') }}</div>@endif</div>
            @else
                <p class="empty-state">No event published yet.</p>
            @endif
        </article>
    </section>
    </div>
    </div>

    <footer class="modules-footer">{{ \App\Models\SystemSetting::branding()['copyright_text'] }} <span>Running month · {{ $runningMonth?->name ?? $monthStart->format('F Y') }}</span></footer>
</main>
<script>
    const liveTime = document.getElementById('live-time');
    const updateClock = () => { liveTime.textContent = new Intl.DateTimeFormat('en-US', { timeZone: 'Asia/Dhaka', hour: 'numeric', minute: '2-digit', second: '2-digit', hour12: true }).format(new Date()); };
    updateClock(); setInterval(updateClock, 1000);
    document.getElementById('member-search').addEventListener('input', event => {
        const term = event.target.value.trim().toLocaleLowerCase();
        document.querySelectorAll('[data-member-search]').forEach(member => { member.hidden = term !== '' && !member.innerText.toLocaleLowerCase().includes(term); });
    });
</script>
</body>
</html>
