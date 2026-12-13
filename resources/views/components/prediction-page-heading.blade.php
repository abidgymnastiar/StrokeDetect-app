@props(['label', 'heading' => null, 'icon', 'centered' => false])

<header @class([
    'relative isolate overflow-hidden rounded-3xl border border-blue-100 dark:border-blue-900',
    'bg-[radial-gradient(ellipse_at_center,#fff_0%,#eff6ff_68%,#dbeafe_100%)] text-center before:pointer-events-none before:absolute before:-bottom-3/4 before:-left-[10%] before:-z-10 before:h-full before:w-[120%] before:-rotate-6 before:rounded-[50%] before:bg-blue-200/25 dark:bg-[radial-gradient(ellipse_at_center,#172554_0%,#0f172a_80%)] dark:before:bg-blue-900/20' => $centered,
    'bg-gradient-to-r from-blue-50 to-blue-100 px-6 py-10 sm:px-9 sm:py-14 lg:px-12 dark:from-slate-900 dark:to-blue-950' => ! $centered,
])>
    <div @class([
        'grid items-center justify-items-center gap-3 px-6 py-10 sm:px-9 sm:py-14 md:grid-cols-[minmax(0,1fr)_minmax(0,2.25fr)_minmax(0,1fr)] md:py-7 lg:px-12' => $centered,
    ])>
        @if ($centered)
            <img src="{{ asset('image/landing-page/image-1.png') }}" alt="" width="716" height="646"
                class="hidden h-auto w-full max-w-56 object-contain md:block">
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
            <h1 @class([
                'text-3xl font-bold leading-tight sm:text-4xl',
                'text-slate-950 dark:text-slate-50' => $centered,
            ])>{{ $title ?? $heading }}</h1>
            <p @class([
                'text-sm leading-relaxed text-slate-600 sm:text-base dark:text-slate-300',
                'max-w-lg' => $centered,
                'max-w-sm' => ! $centered,
            ])>{{ $slot }}</p>
        </div>
        @if ($centered)
            <img src="{{ asset('image/landing-page/image-2.png') }}" alt="" width="686" height="634"
                class="hidden h-auto w-full max-w-56 object-contain md:block">
        @endif
    </div>
</header>
