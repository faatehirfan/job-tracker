@extends('layouts.app')

@section('title', 'Add a company')

@section('content')
    <div class="mx-auto max-w-2xl space-y-6">
        <div>
            <flux:heading size="xl" level="1">{{ __('Add a company') }}</flux:heading>
            <flux:subheading>{{ __('Save a company you want to track job applications for.') }}</flux:subheading>
        </div>

        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
            <form method="POST" action="{{ route('companies.store') }}" class="space-y-5">
                @csrf

                <flux:input
                    name="name"
                    :label="__('Name')"
                    type="text"
                    :value="old('name')"
                />

                <flux:input
                    name="website"
                    :label="__('Website')"
                    type="url"
                    :value="old('website')"
                    placeholder="https://example.com"
                />

                <flux:input
                    name="location"
                    :label="__('Location')"
                    type="text"
                    :value="old('location')"
                />

                <div class="flex items-center gap-3 pt-1">
                    <flux:button type="submit" variant="primary">
                        {{ __('Save') }}
                    </flux:button>
                    <flux:link :href="route('companies.index')" class="text-sm">
                        {{ __('Cancel') }}
                    </flux:link>
                </div>
            </form>
        </div>
    </div>
@endsection
