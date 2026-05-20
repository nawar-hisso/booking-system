<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    $this->user = User::factory()->create([
        'email' => 'demo@example.com',
        'password' => Hash::make('password'),
    ]);
});

it('lets a user log in via the web form', function () {
    $response = $this->post('/login', [
        'email' => 'demo@example.com',
        'password' => 'password',
    ]);

    $response->assertRedirect('/dashboard');
    $this->assertAuthenticatedAs($this->user);
});

it('rejects bad web credentials', function () {
    $response = $this->post('/login', [
        'email' => 'demo@example.com',
        'password' => 'wrong-one',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('protects the dashboard from guests', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});

it('issues a sanctum token on api login', function () {
    $response = $this->postJson('/api/login', [
        'email' => 'demo@example.com',
        'password' => 'password',
        'device_name' => 'phpunit',
    ]);

    $response->assertOk()
        ->assertJsonStructure(['user' => ['id', 'name', 'email'], 'token', 'token_type']);

    expect($this->user->tokens()->count())->toBe(1);
});

it('rejects bad api credentials with 401', function () {
    $response = $this->postJson('/api/login', [
        'email' => 'demo@example.com',
        'password' => 'wrong-one',
    ]);

    $response->assertStatus(401);
});

it('allows logout when a valid token is sent', function () {
    $token = $this->user->createToken('test')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer '.$token)
        ->postJson('/api/logout');

    $response->assertNoContent();
    expect($this->user->tokens()->count())->toBe(0);
});

it('blocks protected api routes without a token', function () {
    $this->postJson('/api/hotels', [])->assertStatus(401);
    $this->postJson('/api/rooms', [])->assertStatus(401);
});
