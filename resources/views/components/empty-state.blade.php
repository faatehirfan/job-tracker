@props([
    'icon' => 'briefcase',
    'heading',
    'description',
])

<div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-zinc-200 px-6 py-12 text-center dark:border-zinc-700">
    <div class="mb-3 flex size-12 items-center justify-center rounded-full bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">
        <flux:icon :name="$icon" class="size-6" />
    </div>
    <flux:heading size="lg">{{ $heading }}</flux:heading>
    <flux:subheading class="mt-1 max-w-sm">{{ $description }}</flux:subheading>
    @isset($action)
        <div class="mt-6">
            {{ $action }}
        </div>
    @endisset
</div>
