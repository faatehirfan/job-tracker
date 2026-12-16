@extends('layouts.app')

@section('title', 'Applications')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <flux:heading size="xl" level="1">{{ __('Applications') }}</flux:heading>
                <flux:subheading>{{ __('Track every role you are targeting, from wishlist to offer.') }}</flux:subheading>
            </div>

            <flux:button :href="route('applications.create')" variant="primary" icon="plus">
                {{ __('Add application') }}
            </flux:button>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:text class="text-sm">{{ __('Total applications') }}</flux:text>
                <flux:heading size="xl" class="mt-1">{{ $applications->count() }}</flux:heading>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:text class="text-sm">{{ __('Interviewing') }}</flux:text>
                <flux:heading size="xl" class="mt-1">
                    {{ $applications->where('status', \App\Enums\ApplicationStatus::Interviewing)->count() }}
                </flux:heading>
            </div>

            <div class="rounded-xl border border-zinc-200 bg-white p-5 dark:border-zinc-700 dark:bg-zinc-900">
                <flux:text class="text-sm">{{ __('Offers') }}</flux:text>
                <flux:heading size="xl" class="mt-1">
                    {{ $applications->where('status', \App\Enums\ApplicationStatus::Offer)->count() }}
                </flux:heading>
            </div>
        </div>

        @if ($applications->isEmpty())
            <x-empty-state
                icon="briefcase"
                :heading="__('No applications yet')"
                :description="__('Add your first job application to start tracking your progress.')"
            >
                <x-slot name="action">
                    <flux:button :href="route('applications.create')" variant="primary" icon="plus">
                        {{ __('Add application') }}
                    </flux:button>
                </x-slot>
            </x-empty-state>
        @else
            <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-zinc-200 bg-zinc-50 text-xs uppercase tracking-wider text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800/50 dark:text-zinc-400">
                            <tr>
                                <th class="px-4 py-3 font-medium">{{ __('Role') }}</th>
                                <th class="px-4 py-3 font-medium">{{ __('Company') }}</th>
                                <th class="px-4 py-3 font-medium">{{ __('Status') }}</th>
                                <th class="px-4 py-3 font-medium">{{ __('Applied on') }}</th>
                                <th class="px-4 py-3 font-medium">{{ __('Tags') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                            @foreach ($applications as $application)
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/40">
                                    <td class="px-4 py-3 font-medium text-zinc-900 dark:text-white">
                                        <flux:link :href="route('applications.show', $application)">
                                            {{ $application->role_title }}
                                        </flux:link>
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-300">
                                        {{ $application->company->name }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <x-status-badge :status="$application->status" />
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        {{ $application->applied_on?->format('j M Y') ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        @if ($application->tags->isNotEmpty())
                                            <div class="flex flex-wrap gap-1">
                                                @foreach ($application->tags as $tag)
                                                    <span class="rounded-full bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-800 dark:bg-zinc-700 dark:text-zinc-200">
                                                        {{ $tag->name }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
@endsection
