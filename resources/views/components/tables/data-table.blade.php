@props([
    'heading',
    'description' => null,
    'summary' => null,
    'footer' => null,
    'labelledBy' => 'admin-table-heading',
])

<section {{ $attributes->class(['overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-zinc-200/60 dark:bg-zinc-900 dark:ring-zinc-800']) }} aria-labelledby="{{ $labelledBy }}">
    <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-5">
        <div>
            <h2 id="{{ $labelledBy }}" class="text-base font-bold">{{ $heading }}</h2>
            @if ($description)
                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ $description }}</p>
            @endif
        </div>
        @isset($actions)
            <div>{{ $actions }}</div>
        @elseif ($summary)
            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 dark:bg-blue-950 dark:text-blue-300">{{ $summary }}</span>
        @endisset
    </div>

    {{ $toolbar ?? '' }}

    <div class="overflow-x-auto px-4 pb-5 sm:px-5">
        {{ $slot }}
    </div>

    @if ($footer)
        <div class="border-t border-zinc-200 px-4 py-4 text-sm text-zinc-500 sm:px-5 dark:border-zinc-800 dark:text-zinc-300">
            {{ $footer }}
        </div>
    @endif
</section>
