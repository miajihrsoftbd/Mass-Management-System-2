<?php

namespace App\Http\Controllers;

use App\Models\BuaBill;
use App\Models\DuePayment;
use App\Models\OtherExpense;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinancialModuleController extends Controller
{
    public function index(): View
    {
        return view('financial.index', ['bills' => BuaBill::latest('bill_date')->get(), 'expenses' => OtherExpense::latest('expense_date')->get(), 'payments' => DuePayment::with('member')->latest('payment_date')->get(), 'members' => Member::where('status', 'active')->orderBy('name')->get()]);
    }

    public function storeBua(Request $request): RedirectResponse
    {
        $data = $request->validate(['title' => 'required|string|max:255', 'amount' => 'required|numeric|min:0', 'paid_amount' => 'nullable|numeric|min:0', 'bill_date' => 'required|date', 'payment_date' => 'nullable|date', 'note' => 'nullable|string']);
        BuaBill::create($data + ['created_by' => auth()->id()]);
        return back()->with('success', 'Bua / Cook bill saved.');
    }

    public function storeExpense(Request $request): RedirectResponse
    {
        $data = $request->validate(['category' => 'required|string|max:100', 'title' => 'required|string|max:255', 'amount' => 'required|numeric|min:0', 'expense_date' => 'required|date', 'paid_by' => 'nullable|string|max:255', 'description' => 'nullable|string']);
        OtherExpense::create($data + ['created_by' => auth()->id()]);
        return back()->with('success', 'Other expense saved.');
    }

    public function storeDue(Request $request): RedirectResponse
    {
        $data = $request->validate(['member_id' => 'required|exists:members,id', 'amount' => 'required|numeric|min:0', 'payment_date' => 'required|date', 'method' => 'required|string|max:50', 'note' => 'nullable|string']);
        DuePayment::create($data + ['created_by' => auth()->id()]);
        return back()->with('success', 'Due payment saved.');
    }
}
