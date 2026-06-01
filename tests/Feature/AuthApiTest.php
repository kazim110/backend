<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_receive_token(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response
            ->assertCreated()
            ->assertJsonStructure([
                'message',
                'user' => ['id', 'name', 'email'],
                'token',
                'redirect_url',
            ])
            ->assertJsonPath('user.roles.0', 'user')
            ->assertJsonPath('redirect_url', url('/login-success'));

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
        ]);
    }

    public function test_user_can_login_and_use_bearer_token(): void
    {
        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
        ]);

        $login = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $token = $login
            ->assertOk()
            ->assertJsonPath('redirect_url', url('/login-success'))
            ->json('token');

        $this
            ->withToken($token)
            ->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('email', 'test@example.com');
    }

    public function test_admin_can_manage_roles(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
        ]);

        $admin->assignRole(Role::findOrCreate('admin', 'web'));
        $token = $admin->createToken('api-token')->plainTextToken;

        $this
            ->withToken($token)
            ->postJson('/api/admin/roles', [
                'name' => 'manager',
                'permissions' => ['roles.view'],
            ])
            ->assertCreated()
            ->assertJsonPath('role.name', 'manager')
            ->assertJsonPath('role.permissions.0.name', 'roles.view');
    }

    public function test_non_admin_cannot_manage_roles(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
        ]);

        $user->assignRole(Role::findOrCreate('user', 'web'));
        $token = $user->createToken('api-token')->plainTextToken;

        $this
            ->withToken($token)
            ->getJson('/api/admin/roles')
            ->assertForbidden();
    }
}
