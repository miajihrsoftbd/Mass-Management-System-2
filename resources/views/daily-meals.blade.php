<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MessMate · Daily Meals</title>
    <link rel="stylesheet" href="{{ asset('css/mess.css') }}"><link rel="stylesheet" href="{{ asset('css/elegant-demo.css') }}"><link rel="stylesheet" href="{{ asset('css/dashboard-modules.css') }}"><link rel="stylesheet" href="{{ asset('css/dashboard-emphasis.css') }}"><link rel="stylesheet" href="{{ asset('css/sidebar-collapse.css') }}"><link rel="stylesheet" href="{{ asset('css/daily-meals.css') }}"><link rel="stylesheet" href="{{ asset('css/daily-meals-toggle.css') }}">
</head>
<body>
@include('partials.sidebar', ['activeMenu' => 'daily'])
<main class="main modules-main daily-meal-page">
    <header class="topbar"><div><span class="crumb">Meals / Daily Management</span><h1>Daily Meal Management</h1></div><div class="top-actions"><div class="top-date"><b>{{ now()->format('D, d M Y') }}</b><span>{{ now()->format('F Y') }}</span></div><div class="top-manager"><img src="{{ asset('assets/profile.jpg') }}" alt="{{ auth()->user()->name }}"><div><small>ENTRY USER</small><b>{{ auth()->user()->name }}</b></div></div></div></header>

    @if(session('success'))<div class="daily-alert success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="daily-alert error">Please check the meal values and try again.</div>@endif

    <section class="daily-toolbar card"><div><span class="eyebrow">DAILY MEAL ENTRY</span><h2>{{ $date->format('d F Y') }}</h2><p>Enter each member's breakfast, lunch and dinner count for this date.</p></div><form method="GET" action="{{ route('daily-meals') }}" class="daily-date-form"><label>Select Date<input type="date" name="date" value="{{ $date->toDateString() }}" required></label><button class="button" type="submit">Load date</button></form></section>

    <section class="module-card card daily-entry-card">
        <div class="module-card-head"><div><span class="eyebrow">MEMBER LIST</span><h2>Meal Count Entry</h2></div><span class="daily-entry-by">Entry by: {{ auth()->user()->name }}</span></div>
        <form method="POST" action="{{ route('daily-meals.store') }}">
            @csrf
            <input type="hidden" name="meal_date" value="{{ $date->toDateString() }}">
            <div class="meal-options"><label><input type="checkbox" name="breakfast_enabled" value="1" @checked($breakfastEnabled) onchange="toggleBreakfast(this)"> Breakfast enabled</label><span>Zero values remove an existing entry.</span></div>
            <div class="table-scroll"><table class="module-table daily-entry-table"><thead><tr><th>Member</th><th>Breakfast</th><th>Lunch</th><th>Dinner</th><th>Total Meals</th></tr></thead><tbody>
                @forelse($members as $member)
                    @php($memberMeals = $mealMap->get($member->id, collect()))
                    @php($breakfast = (float) $memberMeals->get('Breakfast', 0))
                    @php($lunch = (float) $memberMeals->get('Lunch', 0))
                    @php($dinner = (float) $memberMeals->get('Dinner', 0))
                    <tr><td><b>{{ $member->name }}</b><small>{{ ucfirst($member->role) }}</small></td><td><input class="meal-input breakfast-input" type="number" min="0" max="99" step="0.5" name="meals[{{ $member->id }}][Breakfast]" value="{{ old("meals.$member->id.Breakfast", $breakfast) }}" @disabled(!$breakfastEnabled)></td><td><input class="meal-input" type="number" min="0" max="99" step="0.5" name="meals[{{ $member->id }}][Lunch]" value="{{ old("meals.$member->id.Lunch", $lunch) }}"></td><td><input class="meal-input" type="number" min="0" max="99" step="0.5" name="meals[{{ $member->id }}][Dinner]" value="{{ old("meals.$member->id.Dinner", $dinner) }}"></td><td class="row-total">{{ number_format($breakfast + $lunch + $dinner, 2) }}</td></tr>
                @empty<tr><td colspan="5" class="empty-state">No active members found.</td></tr>@endforelse
            </tbody></table></div><div class="daily-entry-footer"><span>Meal entry date: {{ $date->format('d M Y') }}</span><button class="button" type="submit">Save Daily Meals</button></div>
        </form>
    </section>

    <section class="module-card card daily-history-card"><div class="module-card-head"><div><span class="eyebrow">SAVED ENTRIES</span><h2>{{ $date->format('d F Y') }} Meal History</h2></div><span class="member-count">{{ $historyRows->count() }}</span></div><div class="table-scroll"><table class="module-table daily-history-table"><thead><tr><th>Member</th><th>Lunch</th><th>Dinner</th><th>Entry Date</th><th>Entry By</th><th>Actions</th></tr></thead><tbody>@forelse($historyRows as $history)<tr><td>{{ $history->member?->name ?? 'Unknown member' }}</td><td>{{ $history->lunch ? number_format($history->lunch->weight, 2) : '0.00' }}</td><td>{{ $history->dinner ? number_format($history->dinner->weight, 2) : '0.00' }}</td><td>{{ $history->mealDate->format('d M Y') }}</td><td>{{ $history->enteredBy?->name ?? 'System' }}</td><td class="history-actions"><button class="button button-light edit-meal-button" type="button">Edit</button><form method="POST" action="{{ route('daily-meals.member.destroy', $history->member) }}" onsubmit="return confirm('Delete all meal entries for this member on this date?')">@csrf @method('DELETE')<input type="hidden" name="meal_date" value="{{ $history->mealDate->toDateString() }}"><button class="button danger-button" type="submit">Delete</button></form></td></tr>@empty<tr><td colspan="6" class="empty-state">No meal entries saved for this date.</td></tr>@endforelse</tbody></table></div></section>
    <footer class="modules-footer">{{ \App\Models\SystemSetting::branding()['copyright_text'] }} <span>{{ $date->format('d F Y') }} · Daily meal management</span></footer>
</main>
<script>
function toggleBreakfast(checkbox){document.querySelectorAll('.breakfast-input').forEach(input=>{input.disabled=!checkbox.checked})}document.querySelectorAll('.meal-input').forEach(input=>input.addEventListener('input',()=>{const row=input.closest('tr');row.querySelector('.row-total').textContent=[...row.querySelectorAll('.meal-input')].reduce((total,item)=>total+(parseFloat(item.value)||0),0).toFixed(2)}));
const entryCard=document.querySelector('.daily-entry-card'),entryForm=entryCard?.querySelector('form'),historyCard=document.querySelector('.daily-history-card');if(entryCard&&entryForm&&historyCard){const entryHead=entryCard.querySelector('.module-card-head'),historyButton=document.createElement('button'),entryButton=document.createElement('button');historyButton.type='button';historyButton.className='button button-light daily-panel-switch';historyButton.textContent='Meal History';entryHead.querySelector('.daily-entry-by')?.replaceWith(historyButton);entryButton.type='button';entryButton.className='button button-light daily-panel-switch';entryButton.textContent='Meal Entry';historyCard.querySelector('.module-card-head')?.remove();historyCard.classList.add('daily-history-panel');entryCard.append(historyCard);historyCard.prepend(entryButton);const showHistory=()=>{entryForm.classList.add('is-hidden');historyCard.classList.add('is-active');historyButton.hidden=true},showEntry=()=>{entryForm.classList.remove('is-hidden');historyCard.classList.remove('is-active');historyButton.hidden=false};historyButton.addEventListener('click',showHistory);entryButton.addEventListener('click',showEntry);historyCard.querySelectorAll('tbody tr').forEach(row=>{const actions=row.querySelector('.history-actions');if(!actions)return;actions.querySelector('.inline-update')?.classList.add('is-hidden');const edit=document.createElement('button');edit.type='button';edit.className='button button-light edit-meal-button';edit.textContent='Edit';actions.prepend(edit);edit.addEventListener('click',()=>{showEntry();const memberName=row.cells[0]?.textContent.trim();const target=[...entryForm.querySelectorAll('tbody tr')].find(item=>item.cells[0]?.textContent.trim().startsWith(memberName));target?.scrollIntoView({behavior:'smooth',block:'center'});target?.querySelector('input')?.focus()})})}
</script>
</body>
</html>
