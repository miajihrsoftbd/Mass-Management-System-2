<?php

namespace App\Http\Controllers;

use App\Models\Bazar;
use App\Models\Deposit;
use App\Models\Expense;
use App\Models\Meal;
use App\Models\Member;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();
        $members = Member::where('status', 'active')
            ->withSum(['meals as meals_count' => fn ($query) => $query->whereBetween('meal_date', [$monthStart, $monthEnd])], 'weight')
            ->withSum(['deposits as deposit_total' => fn ($query) => $query->whereBetween('payment_date', [$monthStart, $monthEnd])], 'amount')
            ->orderBy('name')->get();
        $totalMeals = (float) Meal::whereNotNull('member_id')->whereBetween('meal_date', [$monthStart, $monthEnd])->sum('weight');
        $totalBazar = (float) Bazar::whereBetween('bazar_date', [$monthStart, $monthEnd])->sum('total_price');
        $totalDeposit = (float) Deposit::whereBetween('payment_date', [$monthStart, $monthEnd])->sum('amount');
        $totalExpense = (float) Expense::whereBetween('expense_date', [$monthStart, $monthEnd])->sum('amount');
        $mealRate = $totalMeals > 0 ? $totalBazar / $totalMeals : 0;
        $sharedExpense = $members->count() > 0 ? $totalExpense / $members->count() : 0;

        $members->each(function (Member $member) use ($mealRate, $sharedExpense): void {
            $member->meals_count = (float) ($member->meals_count ?? 0);
            $member->deposit_total = (float) ($member->deposit_total ?? 0);
            $member->balance = $member->deposit_total - ($member->meals_count * $mealRate) - $sharedExpense;
        });

        return view('dashboard', [
            'members' => $members,
            'meals' => Meal::with('member')->whereDate('meal_date', today())->orderBy('meal_type')->get(),
            'bazar' => Bazar::whereBetween('bazar_date', [$monthStart, $monthEnd])->latest('bazar_date')->take(5)->get(),
            'manager' => Member::where('status', 'active')->where('role', 'manager')->orderBy('name')->first(),
            'totalMembers' => $members->count(), 'totalMeals' => $totalMeals, 'totalBazar' => $totalBazar,
            'totalDeposit' => $totalDeposit, 'totalExpense' => $totalExpense, 'mealRate' => $mealRate,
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
