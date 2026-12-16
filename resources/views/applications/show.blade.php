@extends('layouts.app')

@section('title', $application->role_title)

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div>
            <flux:link :href="route('applications.index')" class="inline-flex items-center gap-1.5 text-sm">
                <flux:icon name="arrow-left" variant="micro" />
                {{ __('Back to applications') }}
            </flux:link>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-3">
                        <flux:heading size="xl" level="1">{{ $application->role_title }}</flux:heading>
                        <x-status-badge :status="$application->status" />
                    </div>
                    <flux:subheading>
                        {{ __('at') }}
                        <flux:link :href="route('companies.show', $application->company)">
                            {{ $application->company->name }}
                        </flux:link>
                    </flux:subheading>
                </div>

                <div class="flex items-center gap-2">
                    <flux:button :href="route('applications.edit', $application)" variant="primary" size="sm" icon="pencil-square">
                        {{ __('Edit') }}
                    </flux:button>

                    <form
                        method="POST"
                        action="{{ route('applications.destroy', $application) }}"
                        onsubmit="return confirm('Delete this application?')"
                    >
                        @csrf
                        @method('DELETE')

                        <flux:button type="submit" variant="danger" size="sm" icon="trash">
                            {{ __('Delete') }}
                        </flux:button>
                    </form>
                </div>
            </div>

            <flux:separator class="my-6" />

            <dl class="grid gap-6 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                        {{ __('Salary (RM per month)') }}
                    </dt>
                    <dd class="mt-1 text-sm text-zinc-900 dark:text-white">
                        {{ $application->salary_min ?? '?' }} – {{ $application->salary_max ?? '?' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                        {{ __('Applied on') }}
                    </dt>
                    <dd class="mt-1 text-sm text-zinc-900 dark:text-white">
                        {{ $application->applied_on?->format('j M Y') ?? 'Not yet' }}
                    </dd>
                </div>

                @if ($application->tags->isNotEmpty())
                    <div class="sm:col-span-2">
                        <dt class="text-sm font-medium text-zinc-500 dark:text-zinc-400">{{ __('Tags') }}</dt>
                        <dd class="mt-1 flex flex-wrap gap-2">
                            @foreach ($application->tags as $tag)
                                <flux:badge color="zinc" size="sm">{{ $tag->name }}</flux:badge>
                            @endforeach
                        </dd>
                    </div>
                @endif

                <div class="sm:col-span-2">
                    <dt class="text-xs font-medium uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                        {{ __('Notes') }}
                    </dt>
                    <dd class="mt-1 whitespace-pre-line text-sm text-zinc-700 dark:text-zinc-300">
                        {{ $application->notes ?? '-' }}
                    </dd>
                </div>
            </dl>
        </div>

        @include('applications._status-history')
    </div>
@endsection
