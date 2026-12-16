<?php

use App\Enums\ApplicationStatus;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\User;

test('the home page redirects to the applications list', function () {
    $this->get('/')->assertRedirect(route('applications.index'));
});

test('guests are redirected to login', function () {
    $this->get(route('applications.index'))->assertRedirect(route('login'));
    $this->get(route('applications.create'))->assertRedirect(route('login'));
});

test('index lists applications with their company', function () {
    $user = User::factory()->create();
    $company = Company::factory()->for($user)->create(['name' => 'Kedai Kopi Digital Sdn Bhd']);

    JobApplication::factory()
        ->for($company)
        ->create(['role_title' => 'Junior Laravel Developer']);

    $this->actingAs($user)
        ->get(route('applications.index'))
        ->assertOk()
        ->assertSee('Junior Laravel Developer')
        ->assertSee('Kedai Kopi Digital Sdn Bhd');
});

test('index runs the same number of queries for 1 or 20 applications', function () {
    $user = User::factory()->create();
    JobApplication::factory()->forUser($user)->count(20)->create();

    // The applications, their companies, their tags.
    $this->expectsDatabaseQueryCount(3);

    $this->actingAs($user)->get(route('applications.index'))->assertOk();
});

test('create shows the form', function () {
    $user = User::factory()->create();
    Company::factory()->for($user)->create(['name' => 'Rimba Labs']);

    $this->actingAs($user)
        ->get(route('applications.create'))
        ->assertOk()
        ->assertSee('Add an application')
        ->assertSee('Rimba Labs');
});

test('store saves a new application and redirects to it', function () {
    $user = User::factory()->create();
    $company = Company::factory()->for($user)->create();

    $response = $this->actingAs($user)->post(route('applications.store'), [
        'company_id' => $company->id,
        'role_title' => 'Junior PHP Developer',
        'status' => 'applied',
        'salary_min' => 3500,
        'salary_max' => 4500,
        'applied_on' => '2026-11-16',
        'notes' => 'Found on the company careers page.',
    ]);

    $application = JobApplication::first();

    $response->assertRedirect(route('applications.show', $application))
        ->assertSessionHas('status', 'Application added.');

    $this->assertDatabaseHas('job_applications', [
        'user_id' => $user->id,
        'company_id' => $company->id,
        'role_title' => 'Junior PHP Developer',
        'status' => 'applied',
        'salary_min' => 3500,
    ]);
});

test('store rejects missing company_id or role_title', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('applications.store'), [
            'company_id' => '',
            'role_title' => '',
            'status' => 'wishlist',
        ])
        ->assertSessionHasErrors(['company_id', 'role_title']);

    expect(JobApplication::count())->toBe(0);
});

test('show displays one application', function () {
    $user = User::factory()->create();
    $application = JobApplication::factory()->forUser($user)->applied()->create([
        'role_title' => 'Backend Developer',
    ]);

    $this->actingAs($user)
        ->get(route('applications.show', $application))
        ->assertOk()
        ->assertSee('Backend Developer')
        ->assertSee($application->company->name)
        ->assertSee('Applied');
});

test('edit shows the form filled in', function () {
    $user = User::factory()->create();
    $application = JobApplication::factory()->forUser($user)->create([
        'role_title' => 'Full-Stack Developer',
    ]);

    $this->actingAs($user)
        ->get(route('applications.edit', $application))
        ->assertOk()
        ->assertSee('value="Full-Stack Developer"', escape: false);
});

test('update changes the application', function () {
    $user = User::factory()->create();
    $application = JobApplication::factory()->forUser($user)->create();

    $this->actingAs($user)->put(route('applications.update', $application), [
        'company_id' => $application->company_id,
        'role_title' => $application->role_title,
        'status' => 'interviewing',
    ])->assertRedirect(route('applications.show', $application));

    expect($application->fresh()->status)->toBe(ApplicationStatus::Interviewing);
});

test('destroy deletes the application', function () {
    $user = User::factory()->create();
    $application = JobApplication::factory()->forUser($user)->create();

    $this->actingAs($user)
        ->delete(route('applications.destroy', $application))
        ->assertRedirect(route('applications.index'));

    $this->assertDatabaseMissing('job_applications', ['id' => $application->id]);
});

test('deleting a company deletes its applications', function () {
    $application = JobApplication::factory()->create();

    $application->company->delete();

    $this->assertDatabaseMissing('job_applications', ['id' => $application->id]);
});
