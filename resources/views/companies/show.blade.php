@extends('layouts.app')

@section('title', $company->name)

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div>
            <flux:link :href="route('companies.index')" class="inline-flex items-center gap-1.5 text-sm">
                <flux:icon name="arrow-left" variant="micro" />
                {{ __('Back to companies') }}
            </flux:link>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div class="space-y-1">
                    <flux:heading size="xl" level="1">{{ $company->name }}</flux:heading>
                    <flux:subheading class="flex flex-wrap items-center gap-2">
                        <span>{{ $company->location ?? 'Location unknown' }}</span>
                        @if ($company->website)
                            <span>·</span>
                            <flux:link :href="$company->website" target="_blank" rel="noopener">
                                {{ $company->website }}
                            </flux:link>
                        @endif
                    </flux:subheading>
                </div>

                <flux:button :href="route('applications.create')" variant="primary" size="sm" icon="plus">
                    {{ __('Add an application') }}
                </flux:button>
            </div>
        </div>

        <div class="space-y-3">
            <flux:heading size="lg">{{ __('Applications') }}</flux:heading>

            @if ($company->jobApplications->isEmpty())
                <x-empty-state
                    icon="briefcase"
                    :heading="__('No applications for this company yet')"
                    :description="__('Add an application when you find a role at this company.')"
                >
                    <x-slot name="action">
                        <flux:button :href="route('applications.create')" variant="primary" size="sm" icon="plus">
                            {{ __('Add an application') }}
                        </flux:button>
                    </x-slot>
                </x-empty-state>
            @else
                <div class="divide-y divide-zinc-200 overflow-hidden rounded-xl border border-zinc-200 bg-white dark:divide-zinc-700 dark:border-zinc-700 dark:bg-zinc-900">
                    @foreach ($company->jobApplications as $application)
                        <div class="flex items-center justify-between gap-4 px-4 py-3 hover:bg-zinc-50 dark:hover:bg-zinc-800/40">
                            <flux:link :href="route('applications.show', $application)" class="font-medium">
                                {{ $application->role_title }}
                            </flux:link>

                            <x-status-badge :status="$application->status" />
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
