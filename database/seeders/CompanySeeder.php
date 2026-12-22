<?php

namespace Database\Seeders;

use App\Enums\ApplicationStatus;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', config('demo.email'))->firstOrFail();

        $tags = Tag::factory()->count(5)->for($user)->create();

        $companies = Company::factory()
            ->count(10)
            ->for($user)
            ->has(
                JobApplication::factory()
                    ->count(3)
                    ->sequence(
                        ['status' => ApplicationStatus::Wishlist],
                        ['status' => ApplicationStatus::Applied, 'applied_on' => now()->subDays(5)],
                        ['status' => ApplicationStatus::Interviewing, 'applied_on' => now()->subDays(12)],
                    ),
            )
            ->create();

        $companies->load('jobApplications');

        foreach ($companies as $company) {
            foreach ($company->jobApplications as $application) {
                $application->tags()->attach(
                    $tags->random(rand(1, 3))->pluck('id'),
                );
            }
        }
    }
}
