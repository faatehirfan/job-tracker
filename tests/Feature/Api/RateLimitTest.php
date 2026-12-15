<?php

use App\Models\User;
use Laravel\Sanctum\Sanctum;

it('throttles authenticated api requests after sixty per minute per user', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    for ($i = 0; $i < 60; $i++) {
        $this->getJson(route('api.v1.applications.index'))
            ->assertOk();
    }

    $this->getJson(route('api.v1.applications.index'))
        ->assertTooManyRequests();
});

it('isolates api rate limits per authenticated user', function () {
    $firstUser = User::factory()->create();
    $secondUser = User::factory()->create();

    Sanctum::actingAs($firstUser);

    for ($i = 0; $i < 60; $i++) {
        $this->getJson(route('api.v1.applications.index'))
            ->assertOk();
    }

    $this->getJson(route('api.v1.applications.index'))
        ->assertTooManyRequests();

    Sanctum::actingAs($secondUser);

    $this->getJson(route('api.v1.applications.index'))
        ->assertOk();
});

it('throttles unauthenticated api requests after sixty per minute per ip', function () {
    for ($i = 0; $i < 60; $i++) {
        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.10'])
            ->postJson(route('api.v1.tokens.store'), [])
            ->assertUnprocessable();
    }

    $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.10'])
        ->postJson(route('api.v1.tokens.store'), [])
        ->assertTooManyRequests();
});
