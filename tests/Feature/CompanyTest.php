<?php

use App\Models\Company;
use App\Models\JobApplication;
use App\Models\User;

test('guests are redirected to login', function () {
    $this->get(route('companies.index'))->assertRedirect(route('login'));
    $this->get(route('companies.create'))->assertRedirect(route('login'));
});

test('index lists companies with their application count', function () {
    $user = User::factory()->create();

    Company::factory()
        ->for($user)
        ->hasJobApplications(2)
        ->create(['name' => 'Rimba Labs']);

    $this->actingAs($user)
        ->get(route('companies.index'))
        ->assertOk()
        ->assertSee('Rimba Labs')
        ->assertSee('<td>2</td>', escape: false);
});

test('create shows the form', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('companies.create'))
        ->assertOk()
        ->assertSee('Add a company');
});

test('store saves a new company', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('companies.store'), [
            'name' => 'Kedai Kopi Digital Sdn Bhd',
            'website' => 'https://kedaikopi.example',
            'location' => 'Cyberjaya',
        ])->assertRedirect(route('companies.show', Company::first()));

    $this->assertDatabaseHas('companies', [
        'user_id' => $user->id,
        'name' => 'Kedai Kopi Digital Sdn Bhd',
    ]);
});

test('company names are unique', function () {
    $user = User::factory()->create();

    Company::factory()->for($user)->create(['name' => 'Rimba Labs']);

    $this->actingAs($user)
        ->post(route('companies.store'), ['name' => 'Rimba Labs'])
        ->assertSessionHasErrors(['name' => 'The name has already been taken.']);

    expect(Company::count())->toBe(1);
});

test('show lists the company applications', function () {
    $user = User::factory()->create();
    $company = Company::factory()->for($user)->create();
    JobApplication::factory()->for($company)->create(['role_title' => 'Junior PHP Developer']);

    $this->actingAs($user)
        ->get(route('companies.show', $company))
        ->assertOk()
        ->assertSee($company->name)
        ->assertSee('Junior PHP Developer');
});

test('companies cannot be edited or deleted yet', function () {
    $user = User::factory()->create();
    $company = Company::factory()->for($user)->create();

    $this->actingAs($user)->get("/companies/{$company->id}/edit")->assertNotFound();
    $this->actingAs($user)->delete("/companies/{$company->id}")->assertMethodNotAllowed();
});
