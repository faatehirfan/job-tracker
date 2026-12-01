<?php

namespace App\Providers;

use App\Models\Company;
use App\Models\JobApplication;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::preventLazyLoading(! app()->isProduction());

        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(app()->isProduction());

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)->mixedCase()->letters()->numbers()->symbols()->uncompromised()
            : null,
        );

        Route::bind('company', function (string $value): Company {
            /** @var User|null $user */
            $user = Auth::user();

            abort_if($user === null, 404);

            return $user->companies()->findOrFail($value);
        });

        Route::bind('application', function (string $value): JobApplication {
            /** @var User|null $user */
            $user = Auth::user();

            abort_if($user === null, 404);

            return $user->jobApplications()->findOrFail($value);
        });
    }
}
