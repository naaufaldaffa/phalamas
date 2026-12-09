<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_production_admin_can_access_the_panel(): void
    {
        config([
            'app.env' => 'production',
            'app.filament_admin_emails' => ['admin@example.com'],
        ]);

        $user = User::factory()->create(['email' => 'Admin@example.com']);

        $this->actingAs($user)
            ->get(route('filament.admin.pages.dashboard'))
            ->assertOk();
    }

    public function test_production_user_outside_the_allowlist_cannot_access_the_panel(): void
    {
        config([
            'app.env' => 'production',
            'app.filament_admin_emails' => ['admin@example.com'],
        ]);

        $user = User::factory()->create(['email' => 'editor@example.com']);

        $this->actingAs($user)
            ->get(route('filament.admin.pages.dashboard'))
            ->assertForbidden();
    }
}
