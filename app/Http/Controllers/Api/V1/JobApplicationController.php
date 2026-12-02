<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\JobApplicationResource;
use App\Models\JobApplication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class JobApplicationController extends Controller
{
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
            ->with('company')
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate($filters['per_page'] ?? 15)
            ->withQueryString();

        return JobApplicationResource::collection($applications);
    }

    /**
     * POST /api/v1/applications
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules(), $this->messages());

        $application = $request->user()->jobApplications()->create($validated);
        $application->load('company');

        return JobApplicationResource::make($application)
            ->response()
            ->setStatusCode(201);
    }

    /**
     * GET /api/v1/applications/{application}
     */
    public function show(JobApplication $application): JobApplicationResource
    {
        $application->load('company');

        return JobApplicationResource::make($application);
    }

    /**
     * PUT or PATCH /api/v1/applications/{application}
     */
    public function update(Request $request, JobApplication $application): JobApplicationResource
    {
        $validated = $request->validate($this->rules(), $this->messages());

        $application->update($validated);
        $application->load('company');

        return JobApplicationResource::make($application);
    }

    /**
     * DELETE /api/v1/applications/{application}
     */
    public function destroy(JobApplication $application): Response
    {
        $application->delete();

        return response()->noContent();
    }

    /**
     * The same rules and messages as the web controller. Week 5 moves them into one form request.
     *
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'company_id' => ['required', 'exists:companies,id'],
            'role_title' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::enum(ApplicationStatus::class)],
            'salary_min' => ['nullable', 'integer', 'min:0'],
            'salary_max' => ['nullable', 'integer', 'gte:salary_min'],
            'applied_on' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'company_id.exists' => 'The selected company does not exist.',
            'salary_max.gte' => 'The maximum salary cannot be lower than the minimum salary.',
        ];
    }
}
