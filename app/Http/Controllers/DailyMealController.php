<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DailyMealController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->date('date')?->startOfDay() ?? today();
        $members = Member::where('status', 'active')->orderBy('name')->get();
        $dailyMeals = Meal::with(['member', 'enteredBy'])
            ->whereDate('meal_date', $date)
            ->whereNotNull('member_id')
            ->orderBy('member_id')
            ->orderBy('meal_type')
            ->get();

        $mealMap = $dailyMeals->groupBy('member_id')->map(
            fn ($items) => $items->keyBy('meal_type')->map(fn (Meal $meal) => (float) $meal->weight)
        );
        $historyRows = $dailyMeals->groupBy('member_id')->map(function ($items) {
            $byType = $items->keyBy('meal_type');
            $first = $items->first();

            return (object) [
                'member' => $first->member,
                'lunch' => $byType->get('Lunch'),
                'dinner' => $byType->get('Dinner'),
                'enteredBy' => $first->enteredBy,
                'mealDate' => $first->meal_date,
            ];
        })->values();

        return view('daily-meals', [
            'date' => $date,
            'members' => $members,
            'dailyMeals' => $dailyMeals,
            'historyRows' => $historyRows,
            'mealMap' => $mealMap,
            'breakfastEnabled' => $request->boolean('breakfast', true),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'meal_date' => ['required', 'date'],
            'breakfast_enabled' => ['nullable', 'boolean'],
            'meals' => ['nullable', 'array'],
            'meals.*.Breakfast' => ['nullable', 'numeric', 'min:0', 'max:99'],
            'meals.*.Lunch' => ['nullable', 'numeric', 'min:0', 'max:99'],
            'meals.*.Dinner' => ['nullable', 'numeric', 'min:0', 'max:99'],
        ]);

        $date = $data['meal_date'];
        $members = Member::where('status', 'active')->pluck('id');
        $types = ['Lunch', 'Dinner'];
        if ($request->boolean('breakfast_enabled')) {
            $types[] = 'Breakfast';
        }

        foreach ($members as $memberId) {
            foreach ($types as $type) {
                $value = (float) data_get($data, "meals.$memberId.$type", 0);
                $query = Meal::where('member_id', $memberId)->where('meal_date', $date)->where('meal_type', $type);

                if ($value <= 0) {
                    $query->delete();
                    continue;
                }

                Meal::updateOrCreate(
                    ['member_id' => $memberId, 'meal_date' => $date, 'meal_type' => $type],
                    ['weight' => $value, 'entered_by' => $request->user()->id]
                );
            }
        }

        return to_route('daily-meals', ['date' => $date])->with('success', 'Daily meal entries saved successfully.');
    }

    public function update(Request $request, Meal $meal): RedirectResponse
    {
        $data = $request->validate([
            'meal_date' => ['required', 'date'],
            'meal_type' => ['required', 'in:Breakfast,Lunch,Dinner'],
            'weight' => ['required', 'numeric', 'min:0.01', 'max:99'],
        ]);

        $meal->update($data + ['entered_by' => $request->user()->id]);

        return to_route('daily-meals', ['date' => $data['meal_date']])->with('success', 'Meal entry updated successfully.');
    }

    public function destroy(Meal $meal): RedirectResponse
    {
        $date = $meal->meal_date->toDateString();
        $meal->delete();

        return to_route('daily-meals', ['date' => $date])->with('success', 'Meal entry deleted successfully.');
    }

    public function destroyMember(Request $request, Member $member): RedirectResponse
    {
        $data = $request->validate([
            'meal_date' => ['required', 'date'],
        ]);

        Meal::where('member_id', $member->id)
            ->whereDate('meal_date', $data['meal_date'])
            ->delete();

        return to_route('daily-meals', ['date' => $data['meal_date']])->with('success', 'Member meal entries deleted successfully.');
    }
}
