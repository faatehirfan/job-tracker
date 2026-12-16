<?php

namespace App\Http\Requests;

use Illuminate\Support\Facades\Gate;

class UpdateJobApplicationRequest extends StoreJobApplicationRequest
{
    public function authorize(): bool
    {
        Gate::authorize('update', $this->route('application'));

        return true;
    }
}
