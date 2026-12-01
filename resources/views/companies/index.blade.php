@extends('layouts.app')

@section('title', 'Companies')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <flux:heading size="xl" level="1">{{ __('Companies') }}</flux:heading>
                <flux:subheading>{{ __('Manage the companies you are targeting or applying to.') }}</flux:subheading>
            </div>

            <flux:button :href="route('companies.create')" variant="primary" icon="plus">
                {{ __('Add a company') }}
            </flux:button>
        </div>

        @if ($companies->isEmpty())
            <x-empty-state
                icon="building-office"
                :heading="__('No companies yet')"
                :description="__('Add your first company before tracking applications for it.')"
            >
                <x-slot name="action">
                    <flux:button :href="route('companies.create')" variant="primary" icon="plus">
                        {{ __('Add a company') }}
                    </flux:button>
                </x-slot>
            </x-empty-state>
        @else
            <div class="overflow-hidden rounded-xl border border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-900">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-zinc-200 bg-zinc-50 text-xs uppercase tracking-wider text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800/50 dark:text-zinc-400">
                            <tr>
                                <th class="px-4 py-3 font-medium">{{ __('Name') }}</th>
                                <th class="px-4 py-3 font-medium">{{ __('Location') }}</th>
                                <th class="px-4 py-3 font-medium">{{ __('Applications') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                            @foreach ($companies as $company)
                                <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/40">
                                    <td class="px-4 py-3 font-medium text-zinc-900 dark:text-white">
                                        <flux:link :href="route('companies.show', $company)">
                                            {{ $company->name }}
                                        </flux:link>
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-300">
                                        {{ $company->location ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                        {{ $company->job_applications_count }}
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
