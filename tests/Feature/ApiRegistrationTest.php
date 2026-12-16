<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('mobile users can register and receive an API token', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'New Student',
        'email' => 'new.student@example.com',
        'password' => 'StrongPass123!',
        'password_confirmation' => 'StrongPass123!',
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('user.name', 'New Student')
        ->assertJsonPath('user.email', 'new.student@example.com')
        ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email']]);

    expect(User::where('email', 'new.student@example.com')->exists())->toBeTrue();
});

test('mobile registration validates required fields and password confirmation', function () {
    $this->postJson('/api/register', [
        'name' => 'New Student',
        'email' => 'new.student@example.com',
        'password' => 'StrongPass123!',
        'password_confirmation' => 'DifferentPass123!',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors('password');
});
