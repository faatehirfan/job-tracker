<?php

use App\Models\User;

it('renders the registration screen', function () {
    $this->get(route('register'))->assertOk();
});

it('registers a new user and redirects to applications', function () {
    $this->post(route('register.store'), [
        'name' => 'New User',
        'email' => 'new@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertSessionHasNoErrors()
        ->assertRedirect(route('applications.index', absolute: false));

    $this->assertAuthenticated();
    expect(User::where('email', 'new@example.com')->exists())->toBeTrue();
});

it('rejects a duplicate email', function () {
    User::factory()->create(['email' => 'taken@example.com']);

    $this->post(route('register.store'), [
        'name' => 'Another User',
        'email' => 'taken@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertSessionHasErrors('email');

    expect(User::where('email', 'taken@example.com')->count())->toBe(1);
});

it('throttles registration after five attempts per minute from the same ip', function () {
    for ($i = 0; $i < 5; $i++) {
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.1'])
            ->post(route('register.store'), [])
            ->assertSessionHasErrors();
    }

    $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.1'])
        ->post(route('register.store'), [])
        ->assertTooManyRequests();
});

it('isolates registration rate limits by ip address', function () {
    for ($i = 0; $i < 5; $i++) {
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.2'])
            ->post(route('register.store'), [])
            ->assertSessionHasErrors();
    }

    $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.2'])
        ->post(route('register.store'), [])
        ->assertTooManyRequests();

    $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.3'])
        ->post(route('register.store'), [])
        ->assertSessionHasErrors();
});
