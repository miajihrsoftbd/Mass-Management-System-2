<?php

namespace App\Http\Controllers;

use App\Models\Bazar;
use App\Models\Meal;
use App\Models\Member;
use Illuminate\View\View;

class MemberDashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        abort_unless($user->member_id && $user->member, 403, 'This account is not linked to a member.');
        $member = $user->member;
        $start = now()->startOfMonth();
        $end = now()->endOfMonth();
        $meals = Meal::where('member_id', $member->id)->whereBetween('meal_date', [$start, $end])->sum('weight');
        $deposit = $member->deposits()->whereBetween('payment_date', [$start, $end])->sum('amount');
        return view('member.dashboard', compact('member', 'meals', 'deposit'));
    }
}
