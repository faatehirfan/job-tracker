<div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
    <flux:heading size="lg">{{ __('History') }}</flux:heading>

    @if ($application->statusChanges->isEmpty())
        <p class="mt-3 text-sm text-zinc-500 dark:text-zinc-400">
            {{ __('No status changes recorded yet.') }}
        </p>
    @else
        <ul class="mt-4 divide-y divide-zinc-200 dark:divide-zinc-700">
            @foreach ($application->statusChanges as $change)
                <li class="py-3 first:pt-0 last:pb-0">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs text-zinc-500 dark:text-zinc-400">
                            {{ $change->created_at?->format('j M Y, H:i') }}
                        </span>

                        <div class="flex flex-wrap items-center gap-2 text-sm font-medium text-zinc-800 dark:text-zinc-200">
                            @if ($change->from_status !== null)
                                {{ $change->from_status->label() }} → {{ $change->to_status->label() }}
                            @else
                                {{ __('Added as :status', ['status' => $change->to_status->label()]) }}
                            @endif
                        </div>
                    </div>

                    @if ($change->note)
                        <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">
                            {{ $change->note }}
                        </p>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</div>
