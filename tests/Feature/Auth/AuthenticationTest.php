<?php

use App\Models\User;

it('renders the login screen', function () {
    $this->get(route('login'))->assertOk();
});

it('authenticates a user and redirects to applications', function () {
    $user = User::factory()->create();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertSessionHasNoErrors()
        ->assertRedirect(route('applications.index', absolute: false));

    $this->assertAuthenticated();
});

it('rejects invalid credentials', function () {
    $user = User::factory()->create();

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('logs out and redirects home', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('home', absolute: false));

    $this->assertGuest();
});

it('redirects guests from applications to login', function () {
    $this->get(route('applications.index'))->assertRedirect(route('login'));
});

it('redirects guests from companies to login', function () {
    $this->get(route('companies.index'))->assertRedirect(route('login'));
});
