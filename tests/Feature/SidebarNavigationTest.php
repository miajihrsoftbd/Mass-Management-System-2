<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_and_financial_pages_share_the_fixed_sidebar(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin', 'status' => 'active']);
        $this->assertSame('super_admin', $admin->role);
        $this->assertSame('active', $admin->status);
        $this->actingAs($admin);

        $dashboard = $this->get(route('dashboard'))->assertOk();
        $financial = $this->get(route('financial.index'))->assertOk();

        foreach ([$dashboard, $financial] as $response) {
            $this->assertSame(1, substr_count($response->getContent(), 'class="sidebar desired-sidebar"'));
            $response->assertSee('HOSTEL / MESS MANAGEMENT', false);
            $response->assertSee('Financial Management', false);
        }

        $financial->assertSee('class="active" href="'.route('financial.index').'"', false);
    }
}
