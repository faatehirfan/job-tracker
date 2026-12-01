@extends('layouts.app')

@section('title', 'Add an application')

@section('content')
    <div class="mx-auto max-w-2xl space-y-6">
        <div>
            <flux:heading size="xl" level="1">{{ __('Add an application') }}</flux:heading>
            <flux:subheading>{{ __('Record a new job role and link it to one of your companies.') }}</flux:subheading>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
            @if ($companies->isEmpty())
                <flux:callout icon="building-office">
                    <flux:callout.heading>{{ __('Add a company first') }}</flux:callout.heading>
                    <flux:callout.text>{{ __('Every application belongs to one of your companies.') }}</flux:callout.text>
                    <x-slot name="actions">
                        <flux:button :href="route('companies.create')" size="sm">{{ __('Add company') }}</flux:button>
                    </x-slot>
                </flux:callout>
            @else
                <form method="POST" action="{{ route('applications.store') }}" class="space-y-6">
                    @csrf

                    @include('applications._form')

                    <div class="flex items-center gap-3">
                        <flux:button type="submit" variant="primary">
                            {{ __('Save') }}
                        </flux:button>
                        <flux:link :href="route('applications.index')" class="text-sm">
                            {{ __('Cancel') }}
                        </flux:link>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endsection
