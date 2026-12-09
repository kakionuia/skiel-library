<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardServicePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_dashboard_service_pages(): void
    {
        $this->get(route('services'))->assertRedirect(route('login'));
        $this->get(route('help'))->assertRedirect(route('login'));
    }

    public function test_approved_member_can_open_service_and_help_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('services'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('User/Services'));

        $this->actingAs($user)
            ->get(route('help'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('User/Help'));
    }
}
