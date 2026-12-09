<?php

namespace App\Http\Controllers;

use App\Models\Bazar;
use App\Models\Deposit;
use App\Models\Expense;
use App\Models\Meal;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        abort_if(auth()->user()->isMember(), 403);
        $status = $request->input('status', 'all');
        $members = Member::query()
            ->withCount('documents')
            ->when(in_array($status, ['active', 'inactive'], true), fn ($query) => $query->where('status', $status))
            ->when($request->filled('search'), function ($query) use ($request): void {
                $term = '%'.$request->string('search')->trim().'%';
                $query->where(fn ($inner) => $inner->where('name', 'like', $term)->orWhere('username', 'like', $term)->orWhere('phone', 'like', $term));
            })
            ->orderBy('name')->get();

        return view('members.index', compact('members', 'status'));
    }

    public function create(): View
    {
        abort_if(auth()->user()->isMember(), 403);
        return view('members.form', ['member' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_if(auth()->user()->isMember(), 403);
        $data = $this->validated($request);
        $data['profile_photo'] = $request->file('profile_photo')?->store('member-photos', 'public');
        unset($data['profile_photo_upload'], $data['documents'], $data['document_type']);
        $member = Member::create($data);
        $this->storeDocuments($request, $member);

        return to_route('members.index')->with('success', 'Member added successfully.');
    }

    public function edit(Member $member): View
    {
        abort_if(auth()->user()->isMember(), 403);
        $member->load('documents');

        return view('members.form', compact('member'));
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        abort_if(auth()->user()->isMember(), 403);
        $data = $this->validated($request, $member);
        if ($request->hasFile('profile_photo')) {
            if ($member->profile_photo) {
                Storage::disk('public')->delete($member->profile_photo);
            }
            $data['profile_photo'] = $request->file('profile_photo')->store('member-photos', 'public');
        }
        unset($data['profile_photo_upload'], $data['documents'], $data['document_type']);
        $member->update($data);
        $this->storeDocuments($request, $member);

        return to_route('members.index')->with('success', 'Member updated successfully.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        abort_if(auth()->user()->isMember(), 403);
        if ($member->profile_photo) {
            Storage::disk('public')->delete($member->profile_photo);
        }
        foreach ($member->documents as $document) {
            Storage::disk('public')->delete($document->file_path);
        }
        $member->delete();

        return to_route('members.index')->with('success', 'Member deleted successfully.');
    }

    public function report(Request $request, Member $member): View
    {
        abort_unless(! auth()->user()->isMember() || auth()->user()->member_id === $member->id, 403);
        $member->load('documents');
        [$start, $end, $periodLabel] = $this->reportRange($request);
        $range = [$start->toDateString(), $end->toDateString()];
        $joiningDate = $member->joining_date?->copy()->startOfDay() ?? Carbon::create(2000, 1, 1);
        $lifetimeRange = [$joiningDate->toDateString(), $end->toDateString()];
        $activeCount = max(Member::where('status', 'active')->count(), 1);

        $periodMeals = (float) Meal::where('member_id', $member->id)->whereBetween('meal_date', $range)->sum('weight');
        $periodDeposits = (float) Deposit::where('member_id', $member->id)->whereBetween('payment_date', $range)->sum('amount');
        $periodMealsAll = (float) Meal::whereNotNull('member_id')->whereBetween('meal_date', $range)->sum('weight');
        $periodBazar = (float) Bazar::whereBetween('bazar_date', $range)->sum('total_price');
        $mealRate = $periodMealsAll > 0 ? $periodBazar / $periodMealsAll : 0;
        $periodMealCost = $periodMeals * $mealRate;
        $periodExpenses = Expense::whereBetween('expense_date', $range)->get();
        $periodBua = (float) $periodExpenses->filter(fn (Expense $expense) => $this->isCategory($expense->category, ['bua', 'bua bill', 'maid', 'maid bill']))->sum('amount') / $activeCount;
        $periodOther = (float) $periodExpenses->reject(fn (Expense $expense) => $this->isCategory($expense->category, ['bua', 'bua bill', 'maid', 'maid bill', 'house rent', 'rent']))->sum('amount') / $activeCount;
        $periodCost = $periodMealCost + $periodBua + $periodOther;

        $totalPaid = (float) Deposit::where('member_id', $member->id)->whereBetween('payment_date', $lifetimeRange)->sum('amount');
        $lifetimeMeals = (float) Meal::where('member_id', $member->id)->whereBetween('meal_date', $lifetimeRange)->sum('weight');
        $allLifetimeMeals = (float) Meal::whereNotNull('member_id')->whereBetween('meal_date', $lifetimeRange)->sum('weight');
        $lifetimeBazar = (float) Bazar::whereBetween('bazar_date', $lifetimeRange)->sum('total_price');
        $lifetimeRate = $allLifetimeMeals > 0 ? $lifetimeBazar / $allLifetimeMeals : 0;
        $lifetimeExpenses = Expense::whereBetween('expense_date', $lifetimeRange)->get();
        $totalBuaBill = (float) $lifetimeExpenses->filter(fn (Expense $expense) => $this->isCategory($expense->category, ['bua', 'bua bill', 'maid', 'maid bill']))->sum('amount') / $activeCount;
        $totalOtherExpenses = (float) $lifetimeExpenses->reject(fn (Expense $expense) => $this->isCategory($expense->category, ['bua', 'bua bill', 'maid', 'maid bill', 'house rent', 'rent']))->sum('amount') / $activeCount;
        $totalMealCost = $lifetimeMeals * $lifetimeRate;
        $totalCost = $totalMealCost + $totalBuaBill + $totalOtherExpenses;

        $previousDeposits = (float) Deposit::where('member_id', $member->id)->whereDate('payment_date', '<', $start)->sum('amount');
        $previousMeals = (float) Meal::where('member_id', $member->id)->whereDate('meal_date', '<', $start)->sum('weight');
        $previousDue = max(($previousMeals * $mealRate) - $previousDeposits, 0);
        $currentDue = max($periodCost - $periodDeposits, 0);

        $transactions = collect();
        Deposit::where('member_id', $member->id)->whereBetween('payment_date', $range)->get()->each(fn (Deposit $deposit) => $transactions->push((object) ['date' => $deposit->payment_date, 'description' => 'Monthly Deposit ('.$deposit->method.')', 'deposit' => (float) $deposit->amount, 'expense' => null]));
        Meal::where('member_id', $member->id)->whereBetween('meal_date', $range)->get()->groupBy('meal_date')->each(function ($meals, $date) use ($transactions, $mealRate): void {
            $transactions->push((object) ['date' => Carbon::parse($date), 'description' => 'Meal Cost', 'deposit' => null, 'expense' => (float) $meals->sum('weight') * $mealRate]);
        });
        $periodExpenses->each(fn (Expense $expense) => $transactions->push((object) ['date' => $expense->expense_date, 'description' => $expense->category, 'deposit' => null, 'expense' => (float) $expense->amount / max(Member::where('status', 'active')->count(), 1)]));

        return view('members.report', compact('member', 'start', 'end', 'periodLabel', 'mealRate', 'periodDeposits', 'periodCost', 'periodMealCost', 'periodBua', 'periodOther', 'totalPaid', 'totalMealCost', 'totalBuaBill', 'totalOtherExpenses', 'totalCost', 'previousDue', 'currentDue', 'transactions'));
    }

    private function validated(Request $request, ?Member $member = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:80', Rule::unique('members', 'username')->ignore($member?->id)],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:120'],
            'present_address' => ['nullable', 'string', 'max:500'],
            'permanent_address' => ['nullable', 'string', 'max:500'],
            'joining_date' => ['required', 'date'],
            'emergency_contact' => ['nullable', 'string', 'max:120'],
            'guardian_information' => ['nullable', 'string', 'max:200'],
            'role' => ['required', 'in:member,manager'],
            'status' => ['required', 'in:active,inactive'],
            'personal_notes' => ['nullable', 'string', 'max:1000'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'document_type' => ['nullable', 'string', 'max:80'],
            'documents.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);
    }

    private function storeDocuments(Request $request, Member $member): void
    {
        foreach ($request->file('documents', []) as $file) {
            $member->documents()->create([
                'document_type' => $request->input('document_type', 'Other'),
                'document_name' => $file->getClientOriginalName(),
                'file_path' => $file->store('member-documents', 'public'),
            ]);
        }
    }

    private function reportRange(Request $request): array
    {
        if ($request->filled('date_from') || $request->filled('date_to')) {
            $start = $request->date('date_from')?->startOfDay() ?? now()->startOfMonth();
            $end = $request->date('date_to')?->endOfDay() ?? $start->copy()->endOfMonth();
            return [$start, $end, $start->format('d M Y').' – '.$end->format('d M Y')];
        }
        $month = max(1, min(12, $request->integer('month', now()->month)));
        $year = max(2000, min(now()->year + 1, $request->integer('year', now()->year)));
        $period = Carbon::create($year, $month, 1);

        return [$period->copy()->startOfMonth(), $period->copy()->endOfMonth(), $period->format('F Y')];
    }

    private function isCategory(?string $category, array $matches): bool
    {
        return in_array(strtolower(trim((string) $category)), $matches, true);
    }
}
