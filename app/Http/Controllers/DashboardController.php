<?php

namespace App\Http\Controllers;

use App\Models\Bazar;
use App\Models\Deposit;
use App\Models\Expense;
use App\Models\Meal;
use App\Models\MealSchedule;
use App\Models\MessMonth;
use App\Models\Member;
use App\Models\Notice;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->isMember() && auth()->user()->member_id) {
            return redirect()->route('member-dashboard');
        }
        $runningMonth = MessMonth::with('manager')->where('status', 'active')->orderByDesc('starts_on')->first();
        $monthStart = $runningMonth?->starts_on ?? now()->startOfMonth();
        $monthEnd = $runningMonth?->ends_on ?? now()->endOfMonth();
        $monthStartDate = $monthStart->toDateString();
        $monthEndDate = $monthEnd->toDateString();
        $members = Member::where('status', 'active')
            ->withSum(['meals as meals_count' => fn ($query) => $query->whereBetween('meal_date', [$monthStartDate, $monthEndDate])], 'weight')
            ->withSum(['deposits as deposit_total' => fn ($query) => $query->whereBetween('payment_date', [$monthStartDate, $monthEndDate])], 'amount')
            ->orderBy('name')->get();
        $totalMeals = (float) Meal::whereNotNull('member_id')->whereBetween('meal_date', [$monthStartDate, $monthEndDate])->sum('weight');
        $totalBazar = (float) Bazar::whereBetween('bazar_date', [$monthStartDate, $monthEndDate])->sum('total_price');
        $totalDeposit = (float) Deposit::whereBetween('payment_date', [$monthStartDate, $monthEndDate])->sum('amount');
        $totalExpense = (float) Expense::whereBetween('expense_date', [$monthStartDate, $monthEndDate])->sum('amount');
        $mealRate = $totalMeals > 0 ? $totalBazar / $totalMeals : 0;
        $sharedExpense = $members->count() > 0 ? $totalExpense / $members->count() : 0;

        $members->each(function (Member $member) use ($mealRate, $sharedExpense): void {
            $member->meals_count = (float) ($member->meals_count ?? 0);
            $member->deposit_total = (float) ($member->deposit_total ?? 0);
            $member->meal_cost = $member->meals_count * $mealRate;
            $member->total_cost = $member->meal_cost + $sharedExpense;
            $member->due_amount = max($member->total_cost - $member->deposit_total, 0);
            $member->balance = max($member->deposit_total - $member->total_cost, 0);
        });

        $todayBazar = Bazar::whereDate('bazar_date', today())->orderBy('item_name')->get();
        $mealSchedules = MealSchedule::where('is_published', true)
            ->whereBetween('scheduled_for', [today()->toDateString(), today()->addDays(7)->toDateString()])
            ->orderBy('scheduled_for')->orderBy('serving_time')->get();
        $latestNotice = Notice::where('type', 'notice')
            ->where('published_at', '<=', now())->latest('published_at')->first();
        $latestEvent = Notice::where('type', 'event')
            ->where('published_at', '<=', now())->latest('published_at')->first();
        $latestManagerMessage = Notice::where('type', 'manager_message')
            ->where('published_at', '<=', now())->latest('published_at')->first();
        $manager = $runningMonth?->manager ?? Member::where('status', 'active')->where('role', 'manager')->orderBy('name')->first();
        $totalMealCost = $members->sum('meal_cost');

        return view('dashboard-modules', [
            'members' => $members,
            'runningMonth' => $runningMonth, 'monthStart' => $monthStart, 'monthEnd' => $monthEnd,
            'manager' => $manager, 'todayBazar' => $todayBazar, 'todayBazarCost' => (float) $todayBazar->sum('total_price'),
            'todayBazarBuyers' => $todayBazar->pluck('purchaser')->filter()->unique()->values(),
            'mealSchedules' => $mealSchedules, 'todayDinner' => $mealSchedules->first(fn ($item) => $item->scheduled_for->isToday() && $item->meal_type === 'Dinner'),
            'tomorrowLunch' => $mealSchedules->first(fn ($item) => $item->scheduled_for->isTomorrow() && $item->meal_type === 'Lunch'),
            'tomorrowDinner' => $mealSchedules->first(fn ($item) => $item->scheduled_for->isTomorrow() && $item->meal_type === 'Dinner'),
            'latestNotice' => $latestNotice, 'latestEvent' => $latestEvent, 'latestManagerMessage' => $latestManagerMessage, 'totalMembers' => $members->count(), 'totalMeals' => $totalMeals,
            'totalMealCost' => $totalMealCost, 'totalBazar' => $totalBazar, 'totalDeposit' => $totalDeposit,
            'totalExpense' => $totalExpense, 'totalDue' => $members->sum('due_amount'),
            'availableBalance' => $totalDeposit - $totalMealCost - $totalExpense, 'mealRate' => $mealRate,
        ]);
    }

    public function memberReport(Member $member)
    {
        abort_unless($member->status === 'active', 404);
        $runningMonth = MessMonth::where('status', 'active')->orderByDesc('starts_on')->first();
        $start = $runningMonth?->starts_on ?? now()->startOfMonth();
        $end = $runningMonth?->ends_on ?? now()->endOfMonth();
        $range = [$start->toDateString(), $end->toDateString()];
        $member->loadSum(['meals as meals_count' => fn ($query) => $query->whereBetween('meal_date', $range)], 'weight');
        $member->loadSum(['deposits as deposit_total' => fn ($query) => $query->whereBetween('payment_date', $range)], 'amount');
        $totalMeals = (float) Meal::whereNotNull('member_id')->whereBetween('meal_date', $range)->sum('weight');
        $totalBazar = (float) Bazar::whereBetween('bazar_date', $range)->sum('total_price');
        $totalExpense = (float) Expense::whereBetween('expense_date', $range)->sum('amount');
        $activeCount = max(Member::where('status', 'active')->count(), 1);
        $rate = $totalMeals > 0 ? $totalBazar / $totalMeals : 0;
        $member->meals_count = (float) ($member->meals_count ?? 0);
        $member->deposit_total = (float) ($member->deposit_total ?? 0);
        $member->meal_cost = $member->meals_count * $rate;
        $member->total_cost = $member->meal_cost + ($totalExpense / $activeCount);
        $member->due_amount = max($member->total_cost - $member->deposit_total, 0);
        $member->balance = max($member->deposit_total - $member->total_cost, 0);

        return view('members.report', [
            'member' => $member, 'monthStart' => $start, 'monthEnd' => $end, 'mealRate' => $rate,
            'meals' => $member->meals()->whereBetween('meal_date', $range)->latest('meal_date')->get(),
            'deposits' => $member->deposits()->whereBetween('payment_date', $range)->latest('payment_date')->get(),
        ]);
    }

    public function quickEntry(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:meal,bazar,deposit'],
            'member_id' => ['required_if:type,meal,deposit', 'nullable', 'exists:members,id'],
            'meal_type' => ['required_if:type,meal', 'nullable', 'in:Breakfast,Lunch,Dinner,Snacks,Special Meal'],
            'weight' => ['required_if:type,meal', 'nullable', 'numeric', 'gt:0'],
            'amount' => ['required_if:type,bazar,deposit', 'nullable', 'numeric', 'gt:0'],
            'item_name' => ['required_if:type,bazar', 'nullable', 'string', 'max:120'],
        ]);
        if ($data['type'] === 'meal') Meal::create(['member_id' => $data['member_id'], 'meal_type' => $data['meal_type'], 'weight' => $data['weight'], 'meal_date' => today()]);
        elseif ($data['type'] === 'deposit') Deposit::create(['member_id' => $data['member_id'], 'amount' => $data['amount'], 'payment_date' => today(), 'method' => 'Cash']);
        else Bazar::create(['item_name' => $data['item_name'], 'quantity' => 1, 'unit_price' => $data['amount'], 'total_price' => $data['amount'], 'purchaser' => Member::where('status', 'active')->where('role', 'manager')->value('name') ?? 'Admin', 'bazar_date' => today()]);
        return back()->with('success', ucfirst($data['type']).' entry saved successfully.');
    }
}
