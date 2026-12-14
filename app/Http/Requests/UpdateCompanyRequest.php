<?php

namespace App\Http\Requests;

use Illuminate\Support\Facades\Gate;

class UpdateCompanyRequest extends StoreCompany
{
    public function authorize(): bool
    {
        Gate::authorize('update', $this->route('company'));

        return true;
    }
}
