<?php

namespace App\Http\Requests;

use App\Enums\ApplicationStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MoveStageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Always true: JobApplicationPolicy decides, in the controller, and answers 404 for anyone but the owner.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * Whether the move itself is allowed (Offer back to Applied is not) is the pipeline rule in
     * ApplicationStatus::canMoveTo(), checked by the service; these rules only check the shape.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(ApplicationStatus::class)],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * The stage to move to, as an enum case.
     */
    public function status(): ApplicationStatus
    {
        return ApplicationStatus::from($this->validated('status'));
    }

    /**
     * The optional note for the history.
     */
    public function note(): ?string
    {
        return $this->validated('note');
    }
}
