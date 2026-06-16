<?php

namespace Tests\Feature;

use App\Models\Opd;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_access_user_management(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);

        $response = $this->actingAs($admin)->get(route('users.index'));

        $response->assertStatus(200);
    }

    public function test_non_admin_cannot_access_user_management(): void
    {
        $auditor = User::factory()->create(['role' => 'auditor']);
        $operator = User::factory()->create(['role' => 'operator_opd']);
        $viewer = User::factory()->create(['role' => 'viewer']);

        $this->actingAs($auditor)->get(route('users.index'))->assertStatus(403);
        $this->actingAs($operator)->get(route('users.index'))->assertStatus(403);
        $this->actingAs($viewer)->get(route('users.index'))->assertStatus(403);
    }

    public function test_super_admin_can_create_user(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);

        $response = $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'New User',
            'email' => 'newuser@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'viewer',
        ]);

        $response->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', ['email' => 'newuser@test.com', 'role' => 'viewer']);
    }

    public function test_super_admin_can_crud_opd(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);

        $response = $this->actingAs($admin)->post(route('opd.store'), [
            'kode' => 'TEST',
            'nama' => 'OPD Test',
            'nama_uk' => 'Sekretariat',
        ]);

        $response->assertRedirect(route('opd.index'));
        $this->assertDatabaseHas('opd', ['kode' => 'TEST']);
        $this->assertDatabaseHas('unit', ['jenis' => 'UK', 'nama' => 'Sekretariat']);
    }

    public function test_non_admin_cannot_create_opd(): void
    {
        $viewer = User::factory()->create(['role' => 'viewer']);

        $response = $this->actingAs($viewer)->post(route('opd.store'), [
            'kode' => 'TEST',
            'nama' => 'OPD Test',
            'nama_uk' => 'Sekretariat',
        ]);

        $response->assertStatus(403);
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->create(['is_active' => false]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertGuest();
    }

    public function test_all_roles_can_access_dashboard(): void
    {
        $roles = ['super_admin', 'auditor', 'operator_opd', 'viewer'];

        foreach ($roles as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)->get(route('dashboard'))->assertStatus(200);
        }
    }

    public function test_all_roles_can_view_opd_list(): void
    {
        $roles = ['super_admin', 'auditor', 'operator_opd'];

        foreach ($roles as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)->get(route('opd.index'))->assertStatus(200);
        }
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('opd.index'))->assertRedirect(route('login'));
        $this->get(route('users.index'))->assertRedirect(route('login'));
    }
}
