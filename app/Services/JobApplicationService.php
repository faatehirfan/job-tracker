<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Models\JobApplication;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class JobApplicationService
{
    /**
     * Create an application owned by this user, with its tags.
     *
     * @param  array<string, mixed>  $data  The validated fields. "tags" is the comma-separated text.
     */
    public function create(User $user, array $data): JobApplication
    {
        // One transaction: the application and its tags are saved together, or not at all.
        return DB::transaction(function () use ($user, $data) {
            $application = new JobApplication(Arr::except($data, 'tags'));

            // user_id is not fillable: the owner is set through the relationship, never from the input.
            $application->user()->associate($user);

            $this->fillAppliedOn($application);
            $application->save();

            $this->syncTags($application, $data);

            return $application;
        });
    }

    /**
     * Update an application with new values.
     *
     * @param  array<string, mixed>  $data  The validated fields. "tags" is the comma-separated text.
     */
    public function update(JobApplication $application, array $data): JobApplication
    {
        return DB::transaction(function () use ($application, $data) {
            $application->fill(Arr::except($data, 'tags'));

            $this->fillAppliedOn($application);
            $application->save();

            $this->syncTags($application, $data);

            return $application;
        });
    }

    /**
     * Delete an application.
     */
    public function delete(JobApplication $application): void
    {
        $application->delete();
    }

    /**
     * The business rule: an application that has left the wishlist was sent on some day. If nobody
     * said which day, it is today.
     */
    private function fillAppliedOn(JobApplication $application): void
    {
        if ($application->status !== ApplicationStatus::Wishlist && $application->applied_on === null) {
            $application->applied_on = today();
        }
    }

    /**
     * Give the application exactly the tags typed, creating the owner's missing tags on the way.
     * No "tags" key at all (an API update that leaves it out) keeps the tags as they are; an empty
     * value removes them all.
     *
     * @param  array<string, mixed>  $data
     */
    private function syncTags(JobApplication $application, array $data): void
    {
        if (! array_key_exists('tags', $data)) {
            return;
        }

        $user = $application->user;

        $tagIds = array_map(
            fn (string $name) => $user->tags()->firstOrCreate(['name' => $name])->id,
            Tag::namesFrom($data['tags']),
        );

        $application->tags()->sync($tagIds);
    }
}
