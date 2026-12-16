<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\MoveStageRequest;
use App\Http\Resources\JobApplicationResource;
use App\Models\JobApplication;
use App\Services\JobApplicationService;
use Illuminate\Support\Facades\Gate;

class JobApplicationStageController extends Controller
{
    public function __construct(private JobApplicationService $applications) {}

    /**
     * POST /api/v1/applications/{application}/stage: move to another stage, answer with the
     * application and its history. A move the pipeline forbids is a 422 on "status".
     */
    public function __invoke(MoveStageRequest $request, JobApplication $application): JobApplicationResource
    {
        Gate::authorize('update', $application);

        $this->applications->moveTo($application, $request->status(), $request->note());
        $application->load(['company', 'tags', 'statusChanges']);

        return JobApplicationResource::make($application);
    }
}
