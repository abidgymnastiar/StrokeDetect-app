@props(['label', 'heading', 'icon', 'centered' => false])

<header @class([
    'relative isolate overflow-hidden px-6 py-10 sm:px-9 sm:py-14 lg:px-12',
    'grid items-center justify-items-center gap-4 rounded-2xl bg-gradient-to-b from-blue-100/80 to-transparent text-center md:grid-cols-[minmax(0,1fr)_minmax(0,3fr)_minmax(0,1fr)] dark:from-blue-950/60' => $centered,
    'rounded-3xl border border-blue-100 bg-gradient-to-r from-blue-50 to-blue-100 dark:border-blue-900 dark:from-slate-900 dark:to-blue-950' => ! $centered,
])>
    @if ($centered)
        <img src="{{ asset('image/global/register.png') }}" alt="" width="1024" height="1024"
            class="hidden h-auto w-full max-w-52 object-contain md:block">
    @else
        <img src="{{ asset('image/global/login.png') }}" alt="" width="1024" height="1024"
            class="absolute -right-4 -top-12 -z-10 hidden w-[min(42%,24rem)] opacity-70 md:block dark:opacity-40">
    @endif
    <div @class([
        'flex min-w-0 flex-col gap-4',
        'items-center' => $centered,
        'items-start md:max-w-[62%] lg:max-w-[min(64%,42rem)]' => ! $centered,
    ])>
        <span class="inline-flex items-center gap-2 rounded-full bg-blue-100 px-3 py-1.5 text-xs font-semibold text-blue-700 dark:bg-blue-900 dark:text-blue-100">
            <x-icon :name="$icon" class="size-4" />
            {{ $label }}
        </span>
        <h1 class="text-3xl font-bold leading-tight sm:text-4xl">{{ $heading }}</h1>
        <p class="max-w-sm text-sm leading-relaxed text-slate-600 sm:text-base dark:text-slate-300">
            {{ $slot }}
        </p>
    </div>
    @if ($centered)
        <img src="{{ asset('image/global/login.png') }}" alt="" width="1024" height="1024"
            class="hidden h-auto w-full max-w-52 object-contain md:block">
    @endif
</header>
