@extends('layouts.app')

@section('title', 'Edit application')

@section('content')
    <div class="mx-auto max-w-2xl space-y-6">
        <div>
            <flux:heading size="xl" level="1">{{ __('Edit: :role', ['role' => $application->role_title]) }}</flux:heading>
            <flux:subheading>{{ __('Update the role details, status, salary range, or notes.') }}</flux:subheading>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
            <form method="POST" action="{{ route('applications.update', $application) }}" class="space-y-6">
                @csrf
                @method('PUT')

                @include('applications._form')

                <div class="flex items-center gap-3">
                    <flux:button type="submit" variant="primary">
                        {{ __('Save changes') }}
                    </flux:button>
                    <flux:link :href="route('applications.show', $application)" class="text-sm">
                        {{ __('Cancel') }}
                    </flux:link>
                </div>
            </form>
        </div>
    </div>
@endsection
