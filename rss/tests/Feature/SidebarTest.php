<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SidebarTest extends TestCase
{
    use RefreshDatabase;

    public function test_sidebar_renders_with_toggle_and_nav_for_authenticated_user(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $res = $this->get('/dashboard');
        $res->assertOk();
        $res->assertSee('<ui-sidebar', false);
        $res->assertSee('data-flux-sidebar-toggle', false);
    }

    public function test_sidebar_shows_department_menu_for_kurikulum_role(): void
    {
        Role::findOrCreate('Kurikulum');
        $user = User::factory()->create();
        $user->assignRole('Kurikulum');
        $this->actingAs($user);

        $res = $this->get('/dashboard');
        $res->assertOk();
        $res->assertSee('Departemen', false);
    }
}

