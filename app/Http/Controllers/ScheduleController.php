<?php

namespace App\Http\Controllers;

use App\Models\MealSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(): View { return view('schedules.index', ['schedules' => MealSchedule::whereDate('scheduled_for', '>=', today())->orderBy('scheduled_for')->orderBy('meal_type')->get()]); }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['scheduled_for' => 'required|date', 'meal_type' => 'required|in:Lunch,Dinner', 'menu' => 'required|string|max:255', 'serving_time' => 'nullable', 'is_published' => 'nullable|boolean']);
        MealSchedule::updateOrCreate(['scheduled_for' => $data['scheduled_for'], 'meal_type' => $data['meal_type']], $data + ['is_published' => $request->boolean('is_published')]);
        return back()->with('success', 'Meal schedule saved.');
    }

    public function destroy(MealSchedule $schedule): RedirectResponse { abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->isManager(), 403); $schedule->delete(); return back()->with('success', 'Meal schedule deleted.'); }
}
