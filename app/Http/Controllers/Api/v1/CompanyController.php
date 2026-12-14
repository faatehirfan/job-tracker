<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCompany;
use App\Http\Requests\UpdateCompanyRequest;
use App\Http\Resources\CompanyResource;
use App\Models\Company;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class CompanyController extends Controller
{
    /**
     * GET /api/v1/companies: your companies, alphabetical, one page at a time.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $companies = $request->user()->companies()
            ->orderBy('name')
            ->paginate($filters['per_page'] ?? 15)
            ->withQueryString();

        return CompanyResource::collection($companies);
    }

    /**
     * POST /api/v1/companies
     */
    public function store(StoreCompany $request): JsonResponse
    {
        $company = $request->user()->companies()->create($request->validated());

        return CompanyResource::make($company)
            ->response()
            ->setStatusCode(201);
    }

    /**
     * GET /api/v1/companies/{company}
     */
    public function show(Company $company): CompanyResource
    {
        Gate::authorize('view', $company);

        return CompanyResource::make($company);
    }

    /**
     * PUT or PATCH /api/v1/companies/{company}
     */
    public function update(UpdateCompanyRequest $request, Company $company): CompanyResource
    {
        $company->update($request->validated());

        return CompanyResource::make($company);
    }

    /**
     * DELETE /api/v1/companies/{company}
     */
    public function destroy(Company $company): Response
    {
        Gate::authorize('delete', $company);

        $company->delete();

        return response()->noContent();
    }
}
