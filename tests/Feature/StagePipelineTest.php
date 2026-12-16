<?php

use App\Enums\ApplicationStatus;
use App\Exceptions\InvalidStatusTransition;
use App\Models\ApplicationStatusChange;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\User;
use App\Services\JobApplicationService;
use Illuminate\Support\Carbon;

beforeEach(function () {
    $this->travelTo(Carbon::parse('2026-12-08 10:00:00'));

    $this->user = User::factory()->create();
    $this->actingAs($this->user);
    $this->company = Company::factory()->for($this->user)->create();
});

/**
 * An application made through the service, so it has its first history row, as in the app.
 */
function applicationAt(User $owner, ApplicationStatus $status): JobApplication
{
    return app(JobApplicationService::class)->create($owner, [
        'company_id' => Company::factory()->for($owner)->create()->id,
        'role_title' => 'Junior Laravel Developer',
        'status' => $status->value,
    ]);
}

test('creating an application writes its first history row', function () {
    $application = applicationAt($this->user, ApplicationStatus::Wishlist);

    $change = $application->statusChanges()->sole();

    expect($change->from_status)->toBeNull()
        ->and($change->to_status)->toBe(ApplicationStatus::Wishlist);
});

test('moving to a later stage changes the status and records the move with its note', function () {
    $application = applicationAt($this->user, ApplicationStatus::Wishlist);

    $this->post(route('applications.stage', $application), [
        'status' => 'applied',
        'note' => 'Sent through the careers page.',
    ])
        ->assertRedirect(route('applications.show', $application))
        ->assertSessionHas('status', 'Moved to Applied.');

    $application->refresh();
    $latest = $application->statusChanges()->first();

    expect($application->status)->toBe(ApplicationStatus::Applied)
        ->and($application->applied_on->toDateString())->toBe('2026-12-08')
        ->and($application->statusChanges()->count())->toBe(2)
        ->and($latest->from_status)->toBe(ApplicationStatus::Wishlist)
        ->and($latest->to_status)->toBe(ApplicationStatus::Applied)
        ->and($latest->note)->toBe('Sent through the careers page.');
});

test('an invalid move goes back with an error on status and changes nothing', function () {
    $application = applicationAt($this->user, ApplicationStatus::Offer);

    $this->from(route('applications.show', $application))
        ->post(route('applications.stage', $application), ['status' => 'applied'])
        ->assertRedirect(route('applications.show', $application))
        ->assertSessionHasErrors(['status' => 'An application cannot move from Offer to Applied.']);

    expect($application->fresh()->status)->toBe(ApplicationStatus::Offer)
        ->and($application->statusChanges()->count())->toBe(1);
});

test('the stage form validates its input', function (array $input) {
    $application = applicationAt($this->user, ApplicationStatus::Wishlist);

    $this->post(route('applications.stage', $application), $input)->assertSessionHasErrors();

    expect($application->fresh()->status)->toBe(ApplicationStatus::Wishlist);
})->with([
    'an unknown status' => [['status' => 'ghosted']],
    'no status' => [['note' => 'Just a note']],
    'a note over 255 characters' => [['status' => 'applied', 'note' => str_repeat('a', 256)]],
]);

test('an edit that changes the status records the move; one that does not records nothing', function () {
    $application = applicationAt($this->user, ApplicationStatus::Applied);
    $form = ['company_id' => $application->company_id, 'role_title' => 'Backend Developer'];

    $this->put(route('applications.update', $application), [...$form, 'status' => 'applied'])
        ->assertSessionHasNoErrors();
    expect($application->statusChanges()->count())->toBe(1);

    $this->put(route('applications.update', $application), [...$form, 'status' => 'interviewing'])
        ->assertSessionHasNoErrors();
    expect($application->statusChanges()->count())->toBe(2)
        ->and($application->statusChanges()->first()->to_status)->toBe(ApplicationStatus::Interviewing);
});

test('an edit cannot move an application backwards', function () {
    $application = applicationAt($this->user, ApplicationStatus::Offer);

    $this->put(route('applications.update', $application), [
        'company_id' => $application->company_id,
        'role_title' => 'Renamed while moving back',
        'status' => 'applied',
    ])->assertSessionHasErrors(['status' => 'An application cannot move from Offer to Applied.']);

    $application->refresh();

    expect($application->status)->toBe(ApplicationStatus::Offer)
        ->and($application->role_title)->toBe('Junior Laravel Developer');
});

test('the edit form only offers the current status and the allowed moves', function () {
    $application = applicationAt($this->user, ApplicationStatus::Offer);

    $this->get(route('applications.edit', $application))
        ->assertOk()
        ->assertSee('value="offer"', escape: false)
        ->assertSee('value="rejected"', escape: false)
        ->assertDontSee('value="wishlist"', escape: false);
});

test('the API moves an application and returns it with its history', function () {
    $application = applicationAt($this->user, ApplicationStatus::Applied);

    $this->postJson(route('api.v1.applications.stage', $application), ['status' => 'interviewing', 'note' => 'Call on Friday'])
        ->assertOk()
        ->assertJsonPath('data.status.value', 'interviewing')
        ->assertJsonPath('data.status_history.0.from.value', 'applied')
        ->assertJsonPath('data.status_history.0.to.value', 'interviewing')
        ->assertJsonPath('data.status_history.0.note', 'Call on Friday')
        ->assertJsonPath('data.status_history.1.from', null)
        ->assertJsonPath('data.status_history.1.to.value', 'applied');
});

test('an invalid move on the API is a 422 in the usual error shape', function () {
    $application = applicationAt($this->user, ApplicationStatus::Rejected);

    $this->postJson(route('api.v1.applications.stage', $application), ['status' => 'offer'])
        ->assertUnprocessable()
        ->assertExactJson([
            'message' => 'An application cannot move from Rejected to Offer.',
            'errors' => ['status' => ['An application cannot move from Rejected to Offer.']],
        ]);
});

test('someone else cannot move your application', function () {
    $application = applicationAt(User::factory()->create(), ApplicationStatus::Wishlist);

    $this->post(route('applications.stage', $application), ['status' => 'applied'])->assertNotFound();
    $this->postJson(route('api.v1.applications.stage', $application), ['status' => 'applied'])
        ->assertNotFound()
        ->assertExactJson(['message' => 'Not found.']);

    expect($application->fresh()->status)->toBe(ApplicationStatus::Wishlist);
});

test('the show page shows the timeline, newest first', function () {
    $application = applicationAt($this->user, ApplicationStatus::Wishlist);
    $this->travel(1)->days();
    app(JobApplicationService::class)->moveTo($application, ApplicationStatus::Applied, 'Sent the CV.');

    $this->get(route('applications.show', $application))
        ->assertOk()
        ->assertSeeInOrder(['History', '9 Dec 2026', 'Wishlist → Applied', 'Sent the CV.', '8 Dec 2026', 'Added as Wishlist']);
});

test('moveTo refuses an invalid move with InvalidStatusTransition', function () {
    $application = applicationAt($this->user, ApplicationStatus::Rejected);

    expect(fn () => app(JobApplicationService::class)->moveTo($application, ApplicationStatus::Applied))
        ->toThrow(InvalidStatusTransition::class, 'An application cannot move from Rejected to Applied.');
});

test('if the history row cannot be written, the status does not change', function () {
    $application = applicationAt($this->user, ApplicationStatus::Wishlist);

    ApplicationStatusChange::creating(fn () => throw new RuntimeException('History is broken.'));

    expect(fn () => app(JobApplicationService::class)->moveTo($application, ApplicationStatus::Applied))
        ->toThrow(RuntimeException::class, 'History is broken.');

    $saved = $application->fresh();

    expect($saved->status)->toBe(ApplicationStatus::Wishlist)
        ->and($saved->applied_on)->toBeNull()
        ->and($saved->statusChanges()->count())->toBe(1);
});
