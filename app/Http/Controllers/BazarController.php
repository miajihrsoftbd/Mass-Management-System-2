<?php

namespace App\Http\Controllers;

use App\Models\Bazar;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BazarController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->date('date')?->startOfDay() ?? today();
        $entries = Bazar::whereDate('bazar_date', $date)->orderBy('item_name')->get();

        return view('bazars', [
            'date' => $date,
            'entries' => $entries,
            'members' => Member::where('status', 'active')->orderBy('name')->get(),
            'totalCost' => (float) $entries->sum('total_price'),
            'editing' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['total_price'] = $data['quantity'] * $data['unit_price'];
        $data['receipt_path'] = $request->file('receipt')?->store('receipts', 'public');
        unset($data['receipt']);
        Bazar::create($data);

        return to_route('bazars', ['date' => $data['bazar_date']])->with('success', 'Bazar entry added successfully.');
    }

    public function edit(Bazar $bazar): View
    {
        $entries = Bazar::whereDate('bazar_date', $bazar->bazar_date)->orderBy('item_name')->get();

        return view('bazars', [
            'date' => $bazar->bazar_date,
            'entries' => $entries,
            'members' => Member::where('status', 'active')->orderBy('name')->get(),
            'totalCost' => (float) $entries->sum('total_price'),
            'editing' => $bazar,
        ]);
    }

    public function update(Request $request, Bazar $bazar): RedirectResponse
    {
        $data = $this->validated($request);
        $data['total_price'] = $data['quantity'] * $data['unit_price'];

        if ($request->hasFile('receipt')) {
            if ($bazar->receipt_path) {
                Storage::disk('public')->delete($bazar->receipt_path);
            }
            $data['receipt_path'] = $request->file('receipt')->store('receipts', 'public');
        }

        unset($data['receipt']);
        $bazar->update($data);

        return to_route('bazars', ['date' => $data['bazar_date']])->with('success', 'Bazar entry updated successfully.');
    }

    public function destroy(Bazar $bazar): RedirectResponse
    {
        $date = $bazar->bazar_date->toDateString();
        if ($bazar->receipt_path) {
            Storage::disk('public')->delete($bazar->receipt_path);
        }
        $bazar->delete();

        return to_route('bazars', ['date' => $date])->with('success', 'Bazar entry deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'bazar_date' => ['required', 'date'],
            'purchaser' => ['required', 'string', 'max:120'],
            'item_name' => ['required', 'string', 'max:120'],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:999999'],
            'quantity_unit' => ['required', 'string', 'max:30'],
            'unit_price' => ['required', 'numeric', 'gte:0', 'max:999999999'],
            'category' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:1000'],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);
    }
}
