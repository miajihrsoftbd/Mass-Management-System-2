<?php

namespace App\Http\Controllers;

use App\Models\Bazar;
use App\Models\Deposit;
use App\Models\Expense;
use App\Models\Meal;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MonthlyReportController extends Controller
{
    public function index(Request $request)
    {
        $month = (int) $request->integer('month', now()->month);
        $year = (int) $request->integer('year', now()->year);
        abort_unless($month >= 1 && $month <= 12 && $year >= 2000 && $year <= now()->year + 1, 404);

        $period = Carbon::create($year, $month, 1);
        $start = $period->copy()->startOfMonth();
        $end = $period->copy()->endOfMonth();
        $range = [$start->toDateString(), $end->toDateString()];

        $members = Member::where('status', 'active')
            ->withSum(['meals as meals_count' => fn ($query) => $query->whereBetween('meal_date', $range)], 'weight')
            ->withSum(['deposits as deposit_total' => fn ($query) => $query->whereBetween('payment_date', $range)], 'amount')
            ->orderBy('name')->get();

        $totalMeals = (float) Meal::whereNotNull('member_id')->whereBetween('meal_date', $range)->sum('weight');
        $totalDeposit = (float) Deposit::whereBetween('payment_date', $range)->sum('amount');
        $totalBazar = (float) Bazar::whereBetween('bazar_date', $range)->sum('total_price');
        $expenses = Expense::whereBetween('expense_date', $range)->get();
        $houseRent = (float) $expenses->filter(fn (Expense $expense) => $this->isCategory($expense->category, ['house rent', 'rent']))->sum('amount');
        $buaBill = (float) $expenses->filter(fn (Expense $expense) => $this->isCategory($expense->category, ['bua bill', 'bua', 'maid bill', 'maid']))->sum('amount');
        $otherExpenses = (float) $expenses->reject(fn (Expense $expense) => $this->isCategory($expense->category, ['house rent', 'rent', 'bua bill', 'bua', 'maid bill', 'maid']))->sum('amount');
        $totalOtherExpenses = $houseRent + $buaBill + $otherExpenses;
        $totalMonthlyExpense = $totalBazar + $totalOtherExpenses;
        $mealRate = $totalMeals > 0 ? $totalBazar / $totalMeals : 0;
        $memberCount = max($members->count(), 1);
        $sharedBuaBill = $buaBill / $memberCount;
        $sharedOtherCost = ($houseRent + $otherExpenses) / $memberCount;

        $members->each(function (Member $member) use ($mealRate, $sharedBuaBill, $sharedOtherCost): void {
            $member->meals_count = (float) ($member->meals_count ?? 0);
            $member->deposit_total = (float) ($member->deposit_total ?? 0);
            $member->meal_cost = $member->meals_count * $mealRate;
            $member->bua_bill = $sharedBuaBill;
            $member->other_cost = $sharedOtherCost;
            $member->total_cost = $member->meal_cost + $member->bua_bill + $member->other_cost;
            $member->due_amount = max($member->total_cost - $member->deposit_total, 0);
            $member->balance = max($member->deposit_total - $member->total_cost, 0);
        });

        if ($request->query('export') === 'csv') {
            return response()->streamDownload(function () use ($members, $period): void {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, ['Monthly Report', $period->format('F Y')]);
                fputcsv($handle, ['Member', 'Deposit', 'Meals', 'Meal Cost', 'Bua Bill', 'Other Cost', 'Due', 'Balance']);
                foreach ($members as $member) {
                    fputcsv($handle, [$member->name, $member->deposit_total, $member->meals_count, $member->meal_cost, $member->bua_bill, $member->other_cost, $member->due_amount, $member->balance]);
                }
                fclose($handle);
            }, 'monthly-report-'.$period->format('Y-m').'.csv', ['Content-Type' => 'text/csv']);
        }

        $years = collect(range(now()->year - 3, now()->year + 1))->push($year)->unique()->sortDesc()->values();

        return view('monthly-report', [
            'period' => $period, 'month' => $month, 'year' => $year, 'years' => $years,
            'members' => $members, 'totalMeals' => $totalMeals, 'totalDeposit' => $totalDeposit,
            'totalBazar' => $totalBazar, 'houseRent' => $houseRent, 'buaBill' => $buaBill,
            'otherExpenses' => $otherExpenses, 'totalOtherExpenses' => $totalOtherExpenses,
            'totalMonthlyIncome' => $totalDeposit, 'totalMonthlyExpense' => $totalMonthlyExpense,
            'totalDue' => $members->sum('due_amount'), 'totalAvailableBalance' => $totalDeposit - $totalMonthlyExpense,
            'mealRate' => $mealRate,
        ]);
    }

    private function isCategory(?string $category, array $matches): bool
    {
        $category = strtolower(trim((string) $category));

        return in_array($category, $matches, true);
    }
}
