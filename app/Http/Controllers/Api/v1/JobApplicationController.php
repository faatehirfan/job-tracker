<?php

namespace App\Http\Controllers\Api\v1;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJobApplicationRequest;
use App\Http\Requests\UpdateJobApplicationRequest;
use App\Http\Resources\JobApplicationResource;
use App\Models\JobApplication;
use App\Services\JobApplicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class JobApplicationController extends Controller
{
    public function __construct(private readonly JobApplicationService $service) {}

    /**
     * GET /api/v1/applications: your applications, newest first, one page at a time.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::enum(ApplicationStatus::class)],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $applications = $request->user()->jobApplications()
            ->with(['company', 'tags'])
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate($filters['per_page'] ?? 15)
            ->withQueryString();

        return JobApplicationResource::collection($applications);
    }

    /**
     * POST /api/v1/applications
     */
    public function store(StoreJobApplicationRequest $request): JsonResponse
    {
        $application = $this->service->create($request->user(), $request->validated());
        $application->load(['company', 'tags']);

        return JobApplicationResource::make($application)
            ->response()
            ->setStatusCode(201);
    }

    /**
     * GET /api/v1/applications/{application}
     */
    public function show(JobApplication $application): JobApplicationResource
    {
        Gate::authorize('view', $application);

        $application->load(['company', 'tags', 'statusChanges']);

        return JobApplicationResource::make($application);
    }

    /**
     * PUT or PATCH /api/v1/applications/{application}
     */
    public function update(UpdateJobApplicationRequest $request, JobApplication $application): JobApplicationResource
    {
        $this->service->update($application, $request->validated());
        $application->load(['company', 'tags']);

        return JobApplicationResource::make($application);
    }

    /**
     * DELETE /api/v1/applications/{application}
     */
    public function destroy(JobApplication $application): Response
    {
        Gate::authorize('delete', $application);

        $this->service->delete($application);

        return response()->noContent();
    }
}
