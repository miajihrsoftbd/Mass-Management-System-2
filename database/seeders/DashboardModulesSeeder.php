<?php

namespace Database\Seeders;

use App\Models\MealSchedule;
use App\Models\MessMonth;
use App\Models\Member;
use App\Models\Notice;
use App\Models\User;
use Illuminate\Database\Seeder;

class DashboardModulesSeeder extends Seeder
{
    public function run(): void
    {
        $manager = Member::where('role', 'manager')->where('status', 'active')->orderBy('name')->first();
        $start = today()->startOfMonth();
        $end = today()->endOfMonth();

        MessMonth::updateOrCreate(
            ['starts_on' => $start->toDateString()],
            ['name' => $start->format('F Y'), 'ends_on' => $end->toDateString(), 'manager_id' => $manager?->id, 'status' => 'active'],
        );

        $menus = [
            [today(), 'Dinner', 'Khichuri & beef bhuna', '21:00'],
            [today()->addDay(), 'Lunch', 'Steamed rice, chicken curry & dal', '13:00'],
            [today()->addDay(), 'Dinner', 'Roti, mixed vegetables & egg curry', '21:00'],
            [today()->addDays(2), 'Lunch', 'Rice, fish curry & seasonal vegetables', '13:00'],
            [today()->addDays(2), 'Dinner', 'Chicken pulao & salad', '21:00'],
        ];

        foreach ($menus as [$date, $type, $menu, $servingTime]) {
            MealSchedule::updateOrCreate(
                ['scheduled_for' => $date->toDateString(), 'meal_type' => $type],
                ['menu' => $menu, 'serving_time' => $servingTime, 'is_published' => true],
            );
        }

        $admin = User::where('role', 'super_admin')->first();
        $notices = [
            ['super_admin', 'Super Admin', 'Monthly accounts review', 'Please review your deposits and meal entries before the monthly accounts are finalized.', null, 'notice'],
            ['manager', $manager?->name ?? 'Mess Manager', 'Tomorrow’s meal plan', 'Please confirm tomorrow’s lunch and dinner menu with the kitchen.', today()->addDay()->setTime(13, 0), 'event'],
        ];

        foreach ($notices as [$role, $name, $title, $description, $eventAt, $type]) {
            Notice::updateOrCreate(
                ['publisher_role' => $role, 'title' => $title],
                ['publisher_id' => $role === 'super_admin' ? $admin?->id : null, 'publisher_name' => $name, 'publisher_photo' => null, 'description' => $description, 'published_at' => now(), 'event_at' => $eventAt, 'type' => $type],
            );
        }
    }
}
