<?php

namespace App\Http\Controllers;

use App\Http\Requests\MoveStageRequest;
use App\Models\JobApplication;
use App\Services\JobApplicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class JobApplicationStageController extends Controller
{
    public function __construct(private JobApplicationService $applications) {}

    /**
     * POST /applications/{application}/stage: move to another stage. Owner only.
     * A move the pipeline forbids comes back to the form as an error on "status" (bootstrap/app.php).
     */
    public function __invoke(MoveStageRequest $request, JobApplication $application): RedirectResponse
    {
        Gate::authorize('update', $application);

        $this->applications->moveTo($application, $request->status(), $request->note());

        return redirect()
            ->route('applications.show', $application)
            ->with('status', 'Moved to '.$application->status->label().'.');
    }
}
