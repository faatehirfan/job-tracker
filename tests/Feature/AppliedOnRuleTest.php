<?php

use App\Enums\ApplicationStatus;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\User;
use App\Services\JobApplicationService;
use Illuminate\Support\Carbon;

beforeEach(function () {
    // Midday in UTC, so "today" is 1 Dec 2026 for the whole test, wherever and whenever it runs.
    $this->travelTo(Carbon::parse('2026-12-01 10:00:00'));

    $this->user = User::factory()->create();
    $this->company = Company::factory()->for($this->user)->create();
});

test('on the web, an application past Wishlist with no date is dated today', function () {
    $this->actingAs($this->user)->post(route('applications.store'), [
        'company_id' => $this->company->id,
        'role_title' => 'Junior Laravel Developer',
        'status' => 'applied',
    ])->assertSessionHasNoErrors();

    expect($this->user->jobApplications()->sole()->applied_on->toDateString())->toBe('2026-12-01');
});

test('the API follows the same rule', function () {
    $this->actingAs($this->user)
        ->postJson(route('api.v1.applications.store'), [
            'company_id' => $this->company->id,
            'role_title' => 'Backend Developer',
            'status' => 'interviewing',
        ])
        ->assertCreated()
        ->assertJsonPath('data.applied_on', '2026-12-01');
});

test('a Wishlist application keeps an empty applied_on', function () {
    $application = app(JobApplicationService::class)->create($this->user, [
        'company_id' => $this->company->id,
        'role_title' => 'Full-Stack Developer',
        'status' => 'wishlist',
    ]);

    expect($application->fresh()->applied_on)->toBeNull();
});

test('a date you give is never overwritten', function () {
    $application = app(JobApplicationService::class)->create($this->user, [
        'company_id' => $this->company->id,
        'role_title' => 'Backend Developer',
        'status' => 'offer',
        'applied_on' => '2026-11-02',
    ]);

    expect($application->fresh()->applied_on->toDateString())->toBe('2026-11-02');
});

test('moving an application out of Wishlist later fills in an empty applied_on', function () {
    $application = JobApplication::factory()->for($this->user)->create([
        'status' => ApplicationStatus::Wishlist,
        'applied_on' => null,
    ]);

    app(JobApplicationService::class)->update($application, ['status' => 'applied']);

    expect($application->fresh()->applied_on->toDateString())->toBe('2026-12-01');
});
