<div class="space-y-5">
    <flux:select name="company_id" :label="__('Company')">
        <option value="">{{ __('Choose a company') }}</option>
        @foreach ($companies as $company)
            <option value="{{ $company->id }}" @selected((string) old('company_id', $application->company_id) === (string) $company->id)>
                {{ $company->name }}
            </option>
        @endforeach
    </flux:select>

    <flux:input
        name="role_title"
        :label="__('Role title')"
        type="text"
        :value="old('role_title', $application->role_title)"
    />

    <flux:select name="status" :label="__('Status')">
        @foreach ($statuses as $status)
            <option value="{{ $status->value }}" @selected(old('status', $application->status?->value) === $status->value)>
                {{ $status->label() }}
            </option>
        @endforeach
    </flux:select>

    <div class="grid gap-4 sm:grid-cols-2">
        <flux:input
            name="salary_min"
            :label="__('Salary from (RM per month)')"
            type="number"
            min="0"
            :value="old('salary_min', $application->salary_min)"
        />

        <flux:input
            name="salary_max"
            :label="__('Salary to (RM per month)')"
            type="number"
            min="0"
            :value="old('salary_max', $application->salary_max)"
        />
    </div>

    <flux:input
        name="applied_on"
        :label="__('Applied on')"
        type="date"
        :value="old('applied_on', $application->applied_on?->format('Y-m-d'))"
    />

    <label for="tags">Tags (separate with commas)</label>
    <input id="tags" name="tags" type="text" value="{{ old('tags', $application->tags->pluck('name')->join(', ')) }}" placeholder="laravel, remote">
    @error('tags') <small>{{ $message }}</small> @enderror

    <flux:textarea
        name="notes"
        :label="__('Notes')"
        rows="4"
    >{{ old('notes', $application->notes) }}</flux:textarea>
</div>
