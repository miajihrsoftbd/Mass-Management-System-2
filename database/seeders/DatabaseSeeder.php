<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Bazar;
use App\Models\Deposit;
use App\Models\Expense;
use App\Models\Meal;
use App\Models\Member;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create(['name' => 'Super Admin', 'email' => 'admin@mess.local']);
        $members = collect([
            ['name' => 'Arif Hossain', 'username' => 'arif', 'phone' => '01711-000001', 'role' => 'manager'],
            ['name' => 'Nusrat Jahan', 'username' => 'nusrat', 'phone' => '01711-000002', 'role' => 'member'],
            ['name' => 'Tanvir Ahmed', 'username' => 'tanvir', 'phone' => '01711-000003', 'role' => 'member'],
            ['name' => 'Sadia Rahman', 'username' => 'sadia', 'phone' => '01711-000004', 'role' => 'member'],
        ])->map(fn ($member) => Member::create($member + ['joining_date' => today()->subMonths(3)]));
        foreach ($members as $member) { Meal::create(['member_id' => $member->id, 'meal_type' => 'Lunch', 'weight' => 1, 'meal_date' => today()]); Deposit::create(['member_id' => $member->id, 'amount' => 3000, 'payment_date' => today()->subDays(2), 'method' => 'bKash']); }
        Bazar::create(['item_name' => 'Rice, lentils & vegetables', 'quantity' => 1, 'unit_price' => 4800, 'total_price' => 4800, 'purchaser' => 'Arif Hossain', 'bazar_date' => today()]);
        Bazar::create(['item_name' => 'Fish & spices', 'quantity' => 1, 'unit_price' => 2100, 'total_price' => 2100, 'purchaser' => 'Tanvir Ahmed', 'bazar_date' => today()->subDay()]);
        Expense::create(['category' => 'Gas bill', 'amount' => 1600, 'expense_date' => today()->subDays(3), 'note' => 'Monthly gas bill']);
    }
}
