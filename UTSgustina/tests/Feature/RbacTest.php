<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('registers a new user with nickname and phone and redirects to user dashboard', function () {
    $response = $this->post('/register', [
        'name' => 'Mahasiswa Test',
        'nickname' => 'Mahasiswa',
        'email' => 'mahasiswa@example.com',
        'phone' => '081234567890',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertRedirect('/dashboard');
    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', [
        'email' => 'mahasiswa@example.com',
        'role' => 'user',
        'nickname' => 'Mahasiswa',
        'phone' => '081234567890',
    ]);
});

it('redirects admin to filament admin panel after login', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'email' => 'admin@test.com',
        'password' => Hash::make('password'),
    ]);

    $response = $this->post('/login', [
        'email' => $admin->email,
        'password' => 'password',
    ]);

    $response->assertRedirect('/admin');
    $this->assertAuthenticatedAs($admin);

    $dashboardResponse = $this->get('/admin/users');
    $dashboardResponse->assertStatus(200);
});

it('prevents regular users from accessing admin user management page', function () {
    $user = User::factory()->create([
        'role' => 'user',
        'email' => 'user@test.com',
        'password' => Hash::make('password'),
    ]);

    $this->actingAs($user);

    $response = $this->get('/admin/users');
    $response->assertStatus(403);
});
