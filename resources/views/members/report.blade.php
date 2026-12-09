<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $member->name }} · Member Report</title><link rel="stylesheet" href="{{ asset('css/mess.css') }}"><link rel="stylesheet" href="{{ asset('css/elegant-demo.css') }}"><link rel="stylesheet" href="{{ asset('css/dashboard-modules.css') }}"><link rel="stylesheet" href="{{ asset('css/dashboard-emphasis.css') }}"></head>
<body>
<main class="member-report-page">
    <a class="report-back" href="{{ route('dashboard') }}">← Back to dashboard</a>
    <section class="running-info card report-profile"><div class="running-manager"><img src="{{ $member->profile_photo ? asset('storage/'.$member->profile_photo) : asset('assets/member-1.jpg') }}" alt="{{ $member->name }}"><div><small>MEMBER REPORT · {{ $monthStart->format('F Y') }}</small><b>{{ $member->name }}</b><span>{{ ucfirst($member->role) }} · {{ $member->phone ?? 'No phone recorded' }}</span></div></div><div class="month-label">{{ $monthStart->format('d M Y') }} – {{ $monthEnd->format('d M Y') }}</div></section>
    <section class="finance-cards report-metrics">
        <article class="metric-card"><span class="metric-icon deposit-icon">৳</span><small>Total Deposit</small><strong>৳ {{ number_format($member->deposit_total, 2) }}</strong></article>
        <article class="metric-card"><span class="metric-icon meal-cost-icon">▦</span><small>Meal Units</small><strong>{{ number_format($member->meals_count, 2) }}</strong></article>
        <article class="metric-card"><span class="metric-icon bazar-cost-icon">◉</span><small>Meal Cost</small><strong>৳ {{ number_format($member->meal_cost, 2) }}</strong></article>
        <article class="metric-card"><span class="metric-icon expense-icon">↗</span><small>Total Cost</small><strong>৳ {{ number_format($member->total_cost, 2) }}</strong></article>
        <article class="metric-card"><span class="metric-icon due-icon">!</span><small>Current Due</small><strong>৳ {{ number_format($member->due_amount, 2) }}</strong></article>
        <article class="metric-card"><span class="metric-icon balance-icon">✓</span><small>Balance / Advance</small><strong>৳ {{ number_format($member->balance, 2) }}</strong></article>
        <article class="metric-card"><span class="metric-icon rate-icon">%</span><small>Meal Rate</small><strong>৳ {{ number_format($mealRate, 2) }}</strong></article>
    </section>
    <div class="report-history-grid">
        <section class="module-card card"><div class="module-card-head"><div><span class="eyebrow">RUNNING MONTH</span><h2>Meal History</h2></div></div>@forelse($meals as $meal)<div class="history-row"><span>{{ $meal->meal_date->format('D, d M Y') }}</span><b>{{ $meal->meal_type }}</b><strong>{{ number_format($meal->weight, 2) }} units</strong></div>@empty<p class="empty-state">No meals recorded for this month.</p>@endforelse</section>
        <section class="module-card card"><div class="module-card-head"><div><span class="eyebrow">RUNNING MONTH</span><h2>Deposit History</h2></div></div>@forelse($deposits as $deposit)<div class="history-row"><span>{{ $deposit->payment_date->format('D, d M Y') }}</span><b>{{ $deposit->method }}</b><strong>৳ {{ number_format($deposit->amount, 2) }}</strong></div>@empty<p class="empty-state">No deposits recorded for this month.</p>@endforelse</section>
    </div>
</main>
</body>
</html>
