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
<aside class="sidebar">
    <button class="sidebar-toggle" id="sidebar-toggle" type="button" aria-label="Collapse sidebar" aria-expanded="true" title="Collapse sidebar"><span aria-hidden="true">&#9776;</span></button>
    <div class="brand"><img src="{{ asset('assets/mess-logo.png') }}" alt="MessMate"><div><strong>MessMate</strong><small>Management Suite</small></div></div>
    <div class="profile"><img src="{{ asset('assets/profile.jpg') }}" alt=""><div><b>{{ auth()->user()->name }}</b><small>{{ str_replace('_', ' ', ucfirst(auth()->user()->role ?? 'member')) }}</small></div><span>⌄</span></div>
    <nav><p>MAIN MENU</p><a class="active" href="{{ route('dashboard') }}">◈ <span>Dashboard</span></a><a href="#member-sidebar">♙ <span>Members</span><em>{{ $totalMembers }}</em></a><a href="{{ route('daily-meals') }}">▦ <span>Daily Meals</span></a><a href="#meal-menu">☰ <span>Meal Menu</span></a><a href="{{ route('bazars') }}">🛒 <span>Today's Bazar</span></a><a href="#financial-summary">৳ <span>Financial Summary</span></a><p>REPORTS</p><a href="{{ route('monthly-reports') }}">¤ <span>Monthly Report</span></a><p>UPDATES</p><a href="#notices">▣ <span>Notices & Events</span></a></nav>
    <div class="side-bottom"><form method="POST" action="{{ route('logout') }}" class="logout-form">@csrf<button class="logout-button" type="submit">↪ <span>Log out</span></button></form><div class="help">?<div><b>Need help?</b><small>View documentation</small></div>→</div><div class="version">MessMate v1.0.0 <span>● Online</span></div></div>
</aside>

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
        @foreach([['super_admin', 'Super Admin Notice'], ['manager', 'Manager Notice']] as [$role, $heading])
            <article class="module-card card notice-card">
                @forelse($notices->get($role, collect())->take(3) as $notice)<div class="notice-item"><div class="publisher"><img src="{{ $notice->publisher_photo ? asset('storage/'.$notice->publisher_photo) : asset('assets/profile.jpg') }}" alt="{{ $notice->publisher_name }}"><div><b>{{ $notice->publisher_name }}</b><small>{{ $notice->published_at->format('d M Y · g:i A') }}</small></div><span class="notice-type">{{ ucfirst($notice->type) }}</span></div><h3>{{ $notice->title }}</h3><p>{{ $notice->description }}</p>@if($notice->event_at)<div class="event-date">Event date · {{ $notice->event_at->format('d M Y · g:i A') }}</div>@endif</div>@empty<p class="empty-state">No {{ strtolower($heading) }} published yet.</p>@endforelse
            </article>
        @endforeach
    </section>
    </div>
    </div>

    <section id="member-sidebar" class="member-sidebar member-finances-wide card">
        <div class="member-sidebar-head"><div><span class="eyebrow">RUNNING MONTH</span><h2>Member Finances</h2></div><span class="member-count">{{ $totalMembers }}</span></div>
        <p class="sidebar-caption">Select a member to open their detailed report.</p>
        <div class="member-finance-table-wrap" id="member-finance-list">
            <table class="member-finance-table"><thead><tr><th>Member</th><th>Total Deposit</th><th>Total Cost</th><th>Current Due</th><th>Balance</th></tr></thead><tbody>
                @forelse($members as $member)
                    <tr data-member-search><td><a class="member-table-link" href="{{ route('members.report', $member) }}"><img src="{{ $member->profile_photo ? asset('storage/'.$member->profile_photo) : asset('assets/member-1.jpg') }}" alt=""><b>{{ $member->name }}</b><span aria-hidden="true">→</span></a></td><td>৳ {{ number_format($member->deposit_total, 2) }}</td><td>৳ {{ number_format($member->total_cost, 2) }}</td><td class="{{ $member->due_amount > 0 ? 'negative' : '' }}">৳ {{ number_format($member->due_amount, 2) }}</td><td class="positive">৳ {{ number_format($member->balance, 2) }}</td></tr>
                @empty<tr><td colspan="5" class="empty-state">No active members found.</td></tr>@endforelse
            </tbody></table>
        </div>
        <div class="sidebar-due"><span>Total member due</span><b>৳ {{ number_format($totalDue, 2) }}</b></div>
    </section>
    <footer class="modules-footer">© {{ now()->year }} MessMate <span>Running month · {{ $runningMonth?->name ?? $monthStart->format('F Y') }}</span></footer>
</main>
<script>
    const sidebar = document.querySelector('.sidebar');
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const isSmallScreen = () => window.matchMedia('(max-width: 750px)').matches;
    const setSidebarState = (expanded) => {
        document.body.classList.toggle('layout-expanded', expanded);
        document.body.classList.toggle('layout-collapsed', !expanded);
        sidebarToggle.setAttribute('aria-expanded', String(expanded));
        sidebarToggle.setAttribute('aria-label', expanded ? 'Collapse sidebar' : 'Expand sidebar');
        sidebarToggle.title = expanded ? 'Collapse sidebar' : 'Expand sidebar';
        sidebarToggle.querySelector('span').innerHTML = expanded ? '&#9776;' : '&#8250;';
        localStorage.setItem(isSmallScreen() ? 'messmate-sidebar-expanded-mobile' : 'messmate-sidebar-expanded-desktop', expanded ? '1' : '0');
    };
    const sidebarStorageKey = isSmallScreen() ? 'messmate-sidebar-expanded-mobile' : 'messmate-sidebar-expanded-desktop';
    const savedSidebarState = localStorage.getItem(sidebarStorageKey);
    setSidebarState(savedSidebarState === null ? !isSmallScreen() : savedSidebarState === '1');
    sidebarToggle.addEventListener('click', () => setSidebarState(!document.body.classList.contains('layout-expanded')));
    window.addEventListener('resize', () => {
        if (isSmallScreen() && !document.body.classList.contains('layout-expanded')) setSidebarState(false);
    });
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
