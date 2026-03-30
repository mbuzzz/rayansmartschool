<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SubjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_subject(): void
    {
        Role::findOrCreate('Admin');

        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        Sanctum::actingAs($admin);

        $res = $this->postJson('/api/v1/subjects', [
            'code' => 'MAT',
            'name' => 'Matematika',
        ]);

        $res->assertCreated();
        $this->assertDatabaseHas('subjects', ['code' => 'MAT', 'name' => 'Matematika']);
    }
}

