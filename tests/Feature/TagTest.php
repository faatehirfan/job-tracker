<?php

use App\Models\Company;
use App\Models\JobApplication;
use App\Models\Tag;
use App\Models\User;
use App\Services\JobApplicationService;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
    $this->company = Company::factory()->for($this->user)->create();
});

/**
 * The names of an application's tags, as the database has them.
 *
 * @return list<string>
 */
function tagNamesOf(JobApplication $application): array
{
    return $application->fresh()->tags->pluck('name')->sort()->values()->all();
}

test('tags are saved trimmed, lowercased and without duplicates', function () {
    $this->post(route('applications.store'), [
        'company_id' => $this->company->id,
        'role_title' => 'Junior Laravel Developer',
        'status' => 'wishlist',
        'tags' => ' Laravel, remote ,laravel,, PHP',
    ])->assertSessionHasNoErrors();

    $application = $this->user->jobApplications()->sole();

    expect(tagNamesOf($application))->toBe(['laravel', 'php', 'remote'])
        ->and($this->user->tags()->count())->toBe(3);
});

test('a tag you already have is reused, not created again', function () {
    foreach (['Backend Developer', 'Full-Stack Developer'] as $role) {
        $this->post(route('applications.store'), [
            'company_id' => $this->company->id,
            'role_title' => $role,
            'status' => 'wishlist',
            'tags' => 'laravel',
        ])->assertSessionHasNoErrors();
    }

    expect(Tag::count())->toBe(1)
        ->and(Tag::sole()->jobApplications()->count())->toBe(2);
});

test('updating replaces the tags with the ones you send', function () {
    $application = app(JobApplicationService::class)->create($this->user, [
        'company_id' => $this->company->id,
        'role_title' => 'Backend Developer',
        'status' => 'wishlist',
        'tags' => 'laravel, remote',
    ]);

    $this->put(route('applications.update', $application), [
        'company_id' => $application->company_id,
        'role_title' => $application->role_title,
        'status' => 'wishlist',
        'tags' => 'php',
    ])->assertSessionHasNoErrors();

    expect(tagNamesOf($application))->toBe(['php']);
});

test('an API update without tags keeps them, and tags sent as null clears them', function () {
    $application = app(JobApplicationService::class)->create($this->user, [
        'company_id' => $this->company->id,
        'role_title' => 'Backend Developer',
        'status' => 'wishlist',
        'tags' => 'laravel, remote',
    ]);
    $required = ['company_id' => $this->company->id, 'role_title' => 'Backend Developer', 'status' => 'wishlist'];

    $this->putJson(route('api.v1.applications.update', $application), $required)
        ->assertOk()
        ->assertJsonPath('data.tags', ['laravel', 'remote']);

    $this->putJson(route('api.v1.applications.update', $application), [...$required, 'tags' => null])
        ->assertOk()
        ->assertJsonPath('data.tags', []);
});

test('tags belong to one user: the same name for someone else is a different tag', function () {
    $someoneElse = User::factory()->create();
    $theirTag = $someoneElse->tags()->create(['name' => 'laravel']);

    $application = app(JobApplicationService::class)->create($this->user, [
        'company_id' => $this->company->id,
        'role_title' => 'Backend Developer',
        'status' => 'wishlist',
        'tags' => 'Laravel',
    ]);

    $myTag = $application->tags()->sole();

    expect(Tag::count())->toBe(2)
        ->and($myTag->user_id)->toBe($this->user->id)
        ->and($myTag->id)->not->toBe($theirTag->id)
        ->and($theirTag->jobApplications()->count())->toBe(0);
});

test('tags that are too long are rejected and nothing is saved', function (string $tags) {
    $this->post(route('applications.store'), [
        'company_id' => $this->company->id,
        'role_title' => 'Backend Developer',
        'status' => 'wishlist',
        'tags' => $tags,
    ])->assertSessionHasErrors('tags');

    expect(JobApplication::count())->toBe(0)
        ->and(Tag::count())->toBe(0);
})->with([
    'one tag over 30 characters' => ['laravel, '.str_repeat('a', 31)],
    'the whole field over 255 characters' => [implode(',', array_fill(0, 30, 'abcdefghi'))],
]);

test('the list and the show page show the tags', function () {
    $application = app(JobApplicationService::class)->create($this->user, [
        'company_id' => $this->company->id,
        'role_title' => 'Backend Developer',
        'status' => 'wishlist',
        'tags' => 'remote-first',
    ]);

    $this->get(route('applications.index'))->assertOk()->assertSee('remote-first');
    $this->get(route('applications.show', $application))->assertOk()->assertSee('remote-first');
    $this->get(route('applications.edit', $application))->assertOk()->assertSee('value="remote-first"', escape: false);
});

test('the API gives tags as a list of names', function () {
    $application = app(JobApplicationService::class)->create($this->user, [
        'company_id' => $this->company->id,
        'role_title' => 'Backend Developer',
        'status' => 'wishlist',
        'tags' => 'remote, laravel',
    ]);

    $this->getJson(route('api.v1.applications.index'))
        ->assertOk()
        ->assertJsonPath('data.0.tags', ['laravel', 'remote']);

    $this->getJson(route('api.v1.applications.show', $application))
        ->assertOk()
        ->assertJsonPath('data.tags', ['laravel', 'remote']);
});

test('if saving the tags fails, the application is not saved either', function () {
    Tag::creating(fn () => throw new RuntimeException('The tags table is broken.'));

    expect(fn () => app(JobApplicationService::class)->create($this->user, [
        'company_id' => $this->company->id,
        'role_title' => 'Backend Developer',
        'status' => 'wishlist',
        'tags' => 'laravel',
    ]))->toThrow(RuntimeException::class, 'The tags table is broken.');

    expect(JobApplication::count())->toBe(0);
});
