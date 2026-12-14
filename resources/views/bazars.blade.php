<!doctype html>
<html lang="en">
<head>
    <link rel="stylesheet" href="{{ asset('css/bazars-layout.css') }}">
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MessMate · Bazar Management</title>
    <link rel="stylesheet" href="{{ asset('css/mess.css') }}"><link rel="stylesheet" href="{{ asset('css/elegant-demo.css') }}"><link rel="stylesheet" href="{{ asset('css/dashboard-modules.css') }}"><link rel="stylesheet" href="{{ asset('css/dashboard-emphasis.css') }}"><link rel="stylesheet" href="{{ asset('css/sidebar-collapse.css') }}"><link rel="stylesheet" href="{{ asset('css/bazars.css') }}">
</head>
<body>
@include('partials.sidebar', ['activeMenu' => 'bazar'])
<main class="main modules-main bazar-page">
    <header class="topbar"><div><span class="crumb">Management / Bazar</span><h1>Bazar Management</h1></div><div class="top-actions"><div class="top-date"><b>{{ now()->format('D, d M Y') }}</b><span>{{ now()->format('F Y') }}</span></div><div class="top-manager"><img src="{{ asset('assets/profile.jpg') }}" alt="{{ auth()->user()->name }}"><div><small>ENTRY USER</small><b>{{ auth()->user()->name }}</b></div></div></div></header>
    @if(session('success'))<div class="bazar-alert success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="bazar-alert error">Please check the bazar details and try again.</div>@endif
    <section class="bazar-toolbar card"><div><span class="eyebrow">DAILY BAZAR</span><h2>{{ $date->format('d F Y') }}</h2><p>Record every item purchased for the selected date.</p></div><form method="GET" action="{{ route('bazars') }}" class="bazar-date-form"><label>Select Date<input type="date" name="date" value="{{ $date->toDateString() }}" required></label><button class="button" type="submit">Load date</button></form></section>
    <section class="module-card card bazar-form-card">
        <div class="module-card-head"><div><h2>{{ $editing ? 'Edit Bazar Item' : 'Add Bazar Item' }}</h2></div></div>
        <form method="POST" action="{{ $editing ? route('bazars.update', $editing) : route('bazars.store') }}" enctype="multipart/form-data" class="bazar-form">
            @csrf @if($editing) @method('PUT') @endif
            <div class="bazar-form-grid">
                <label>Bazar Date<input type="date" name="bazar_date" value="{{ old('bazar_date', $editing?->bazar_date?->toDateString() ?? $date->toDateString()) }}" required></label>
                <label>Buyer Name<select name="purchaser" required><option value="">Select member</option>@foreach($members as $member)<option value="{{ $member->name }}" @selected(old('purchaser', $editing?->purchaser) === $member->name)>{{ $member->name }}</option>@endforeach</select></label>
                <label>Item Name<input type="text" name="item_name" value="{{ old('item_name', $editing?->item_name) }}" placeholder="Rice, Chicken..." required></label>
                <label>Quantity<input type="number" name="quantity" min="0.01" step="0.01" value="{{ old('quantity', $editing?->quantity) }}" required></label>
                <label>Unit<select name="quantity_unit" required>@foreach(['unit','KG','gram','liter','packet','lot','dozen'] as $unit)<option value="{{ $unit }}" @selected(old('quantity_unit', $editing?->quantity_unit ?? 'unit') === $unit)>{{ $unit }}</option>@endforeach</select></label>
                <label>Unit Price (৳)<input type="number" name="unit_price" min="0" step="0.01" value="{{ old('unit_price', $editing?->unit_price) }}" required></label>
                <label>Description<textarea name="description" rows="1" placeholder="Optional notes">{{ old('description', $editing?->description) }}</textarea></label>
            </div>
            <div class="bazar-form-footer"><span>Selected date: {{ $date->format('d M Y') }}</span><div><a class="button button-light" href="{{ route('bazars', ['date' => $date->toDateString()]) }}">Cancel</a><button class="button" type="submit">{{ $editing ? 'Update Item' : 'Add Item' }}</button></div></div>
        </form>
    </section>
    <section class="module-card card bazar-list-card">
        <div class="module-card-head"><div><h2>Daily Bazar Items</h2><span class="bazar-form-note">{{ $entries->count() }} item(s) recorded for {{ $date->format('d M Y') }}</span></div><strong class="bazar-total">৳ {{ number_format($totalCost, 2) }}</strong></div>
        <div class="table-scroll"><table class="module-table"><thead><tr><th>Item</th><th>Quantity</th><th>Unit Price</th><th>Total Price</th><th>Buyer</th><th>Action</th></tr></thead><tbody>@forelse($entries as $entry)<tr><td><b>{{ $entry->item_name }}</b><small>{{ $entry->description }}</small></td><td>{{ number_format($entry->quantity, 2) }} {{ $entry->quantity_unit }}</td><td>৳ {{ number_format($entry->unit_price, 2) }}</td><td><b>৳ {{ number_format($entry->total_price, 2) }}</b></td><td>{{ $entry->purchaser }}</td><td class="bazar-actions"><a class="button button-light" href="{{ route('bazars.edit', $entry) }}">Edit</a><form method="POST" action="{{ route('bazars.destroy', $entry) }}" onsubmit="return confirm('Delete this bazar item?')">@csrf @method('DELETE')<button class="button danger-button" type="submit">Delete</button></form></td></tr>@empty<tr><td colspan="6" class="empty-state">No bazar items recorded for this date.</td></tr>@endforelse</tbody></table></div>
    </section>
    <footer class="modules-footer">{{ \App\Models\SystemSetting::branding()['copyright_text'] }} <span>{{ $date->format('d F Y') }} · Bazar management</span></footer>
</main>
</body>
</html>
