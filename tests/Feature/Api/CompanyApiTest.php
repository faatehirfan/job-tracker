<?php

use App\Models\Company;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

test('guests cannot access the companies api', function () {
    $this->getJson(route('api.v1.companies.index'))->assertUnauthorized();
    $this->postJson(route('api.v1.companies.store'), [])->assertUnauthorized();
});

test('index lists only the authenticated users companies', function () {
    $alice = User::factory()->create();
    $bob = User::factory()->create();

    Company::factory()->for($alice)->create(['name' => 'Alice Corp']);
    Company::factory()->for($bob)->create(['name' => 'Bob Corp']);

    Sanctum::actingAs($alice);

    $this->getJson(route('api.v1.companies.index'))
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.name', 'Alice Corp');
});

test('store creates a company with valid input', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $this->postJson(route('api.v1.companies.store'), [
        'name' => 'Rimba Labs',
        'website' => 'https://rimba.example',
        'location' => 'Cyberjaya',
    ])
        ->assertCreated()
        ->assertJsonPath('data.name', 'Rimba Labs')
        ->assertJsonPath('data.website', 'https://rimba.example')
        ->assertJsonPath('data.location', 'Cyberjaya');

    $this->assertDatabaseHas('companies', [
        'user_id' => $user->id,
        'name' => 'Rimba Labs',
    ]);
});

test('store rejects invalid input and duplicate company names for the same user', function () {
    $user = User::factory()->create();
    Company::factory()->for($user)->create(['name' => 'Rimba Labs']);
    Sanctum::actingAs($user);

    $this->postJson(route('api.v1.companies.store'), [
        'name' => 'Rimba Labs',
        'website' => 'not-a-url',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'website']);
});

test('show returns the users company and 404 for another users company', function () {
    $alice = User::factory()->create();
    $bob = User::factory()->create();
    $alicesCompany = Company::factory()->for($alice)->create(['name' => 'Alice Corp']);
    $bobsCompany = Company::factory()->for($bob)->create(['name' => 'Bob Corp']);

    Sanctum::actingAs($alice);

    $this->getJson(route('api.v1.companies.show', $alicesCompany))
        ->assertOk()
        ->assertJsonPath('data.name', 'Alice Corp');

    $this->getJson(route('api.v1.companies.show', $bobsCompany))
        ->assertNotFound();
});

test('update modifies a company and allows keeping the same name', function () {
    $user = User::factory()->create();
    $company = Company::factory()->for($user)->create([
        'name' => 'Rimba Labs',
        'location' => 'Kuala Lumpur',
    ]);

    Sanctum::actingAs($user);

    $this->putJson(route('api.v1.companies.update', $company), [
        'name' => 'Rimba Labs',
        'website' => 'https://rimba.example',
        'location' => 'Penang',
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Rimba Labs')
        ->assertJsonPath('data.location', 'Penang');

    expect($company->fresh()->location)->toBe('Penang');
});

test('update rejects renaming to another existing company of the same user', function () {
    $user = User::factory()->create();
    Company::factory()->for($user)->create(['name' => 'Existing Corp']);
    $company = Company::factory()->for($user)->create(['name' => 'Original Corp']);

    Sanctum::actingAs($user);

    $this->putJson(route('api.v1.companies.update', $company), [
        'name' => 'Existing Corp',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name']);
});

test('destroy deletes the users company and returns 404 for another users company', function () {
    $alice = User::factory()->create();
    $bob = User::factory()->create();
    $alicesCompany = Company::factory()->for($alice)->create();
    $bobsCompany = Company::factory()->for($bob)->create();

    Sanctum::actingAs($alice);

    $this->deleteJson(route('api.v1.companies.destroy', $alicesCompany))
        ->assertNoContent();

    expect($alicesCompany->fresh())->toBeNull();

    $this->deleteJson(route('api.v1.companies.destroy', $bobsCompany))
        ->assertNotFound();

    expect($bobsCompany->fresh())->not->toBeNull();
});
