<div x-data="adminLayout" @resize.window.debounce="updateViewport()" @keydown.escape.window="closeMobileNavigation()"
    class="admin-layout min-h-screen bg-zinc-50 text-zinc-900 dark:bg-zinc-950 dark:text-zinc-100">
    <button type="button" aria-label="Tutup navigasi" x-show="mobileOpen" style="display: none"
        @click="closeMobileNavigation()" tabindex="-1" class="fixed inset-0 z-20 bg-zinc-950/50 lg:hidden"></button>

    @php
        $menu = [
            'Overview' => [
                ['label' => 'Dashboards', 'icon' => 'monitor-dot', 'route' => 'admin.dashboard'],
                ['label' => 'Reports', 'icon' => 'file-text'],
            ],
            'Apps' => [
                ['label' => 'Users', 'icon' => 'contact', 'route' => 'admin.users.index', 'active' => 'admin.users.*'],
                ['label' => 'Detection Results', 'icon' => 'activity'],
                ['label' => 'C4.5 Model', 'icon' => 'git-branch'],
                ['label' => 'HR Management', 'icon' => 'circuit-board', 'submenu' => true],
                ['label' => 'Invoice', 'icon' => 'file-text', 'submenu' => true],
            ],
            'Extra' => [
                ['label' => 'Pages', 'icon' => 'package', 'submenu' => true],
            ],
        ];
    @endphp

    <aside id="admin-navigation" :class="{
        '!visible translate-x-0': mobileOpen,
        'invisible -translate-x-full': ! mobileOpen,
    }" class="invisible fixed inset-y-0 left-0 z-30 flex w-[260px] flex-col overflow-y-auto border-e border-zinc-200 bg-white text-zinc-600 transition-[transform,width] lg:!visible lg:!translate-x-0 lg:group-data-[admin-sidebar-collapsed=true]/admin-sidebar:w-[70px] dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-300"
        @scroll.passive="sidebarLabel = null">
        <a href="{{ route('admin.dashboard') }}" aria-label="StrokeDetect" class="flex h-[70px] shrink-0 items-center px-6 lg:group-data-[admin-sidebar-collapsed=true]/admin-sidebar:justify-center lg:group-data-[admin-sidebar-collapsed=true]/admin-sidebar:px-0">
            <img src="{{ asset('image/logo/logo.png') }}" alt="" width="116" height="45"
                class="h-auto w-[116px] rounded lg:group-data-[admin-sidebar-collapsed=true]/admin-sidebar:hidden dark:bg-white dark:px-1">
            <img src="{{ asset('image/logo/logo-1.png') }}" alt="" width="28" height="28"
                class="hidden size-7 object-contain lg:group-data-[admin-sidebar-collapsed=true]/admin-sidebar:block">
        </a>

        <nav aria-label="Navigasi admin" class="flex flex-col gap-4 px-3 pt-5 lg:group-data-[admin-sidebar-collapsed=true]/admin-sidebar:gap-1">
            @foreach ($menu as $group => $items)
                <div role="group" aria-label="{{ $group }}" class="flex flex-col gap-1">
                    <p aria-hidden="true" class="px-4 pb-1 pt-1 text-xs font-semibold uppercase tracking-widest lg:group-data-[admin-sidebar-collapsed=true]/admin-sidebar:hidden">{{ $group }}</p>
                    @foreach ($items as $item)
                        @php
                            $destination = $item['route'] ?? null;
                            $isCurrent = $destination && request()->routeIs($item['active'] ?? $destination);
                        @endphp
                        <{{ $destination ? 'a' : 'span' }}
                            @if ($destination)
                                href="{{ route($destination) }}"
                            @else
                                role="link" aria-disabled="true"
                            @endif
                            @if ($isCurrent) aria-current="page" @endif
                            aria-label="{{ $item['label'] }}"
                            @if (! $destination) :title="isDesktop && desktopCollapsed ? null : @js($item['label'].' · Belum tersedia')" @endif
                            data-sidebar-label="{{ $item['label'] }}{{ $destination ? '' : ' · Belum tersedia' }}"
                            @mouseenter="showSidebarLabel($el)" @mouseleave="sidebarLabel = null"
                            @focus="showSidebarLabel($el)" @blur="sidebarLabel = null"
                            @class([
                                'flex min-h-[34px] items-center gap-3 whitespace-nowrap rounded-md px-3 text-sm font-medium transition-colors lg:group-data-[admin-sidebar-collapsed=true]/admin-sidebar:justify-center lg:group-data-[admin-sidebar-collapsed=true]/admin-sidebar:px-0',
                                'bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300' => $isCurrent,
                                'hover:bg-zinc-100 hover:text-zinc-900 dark:hover:bg-zinc-800 dark:hover:text-white' => $destination && ! $isCurrent,
                                'cursor-default' => ! $destination,
                                'lg:group-data-[admin-sidebar-collapsed=true]/admin-sidebar:hover:bg-blue-50 lg:group-data-[admin-sidebar-collapsed=true]/admin-sidebar:hover:text-blue-700 dark:lg:group-data-[admin-sidebar-collapsed=true]/admin-sidebar:hover:bg-blue-950/60 dark:lg:group-data-[admin-sidebar-collapsed=true]/admin-sidebar:hover:text-blue-300' => ! $isCurrent,
                            ])>
                            <x-icon :name="$item['icon']" />
                            <span class="lg:group-data-[admin-sidebar-collapsed=true]/admin-sidebar:hidden">{{ $item['label'] }}</span>
                            @if ($item['submenu'] ?? false)
                                <x-icon name="chevron-right" class="ms-auto size-4 lg:group-data-[admin-sidebar-collapsed=true]/admin-sidebar:hidden" />
                            @endif
                        </{{ $destination ? 'a' : 'span' }}>
                    @endforeach
                </div>
            @endforeach
        </nav>
    </aside>

    <div x-show="sidebarLabel" x-text="sidebarLabel?.text" :style="{ top: sidebarLabel?.center + 'px' }"
        aria-hidden="true" style="display: none"
        class="pointer-events-none fixed left-[76px] z-40 hidden min-w-44 -translate-y-1/2 rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm font-medium text-blue-700 shadow-sm lg:block dark:border-zinc-700 dark:bg-zinc-900 dark:text-blue-300"></div>

    <div class="flex min-h-screen min-w-0 flex-col transition-[padding] lg:pl-[260px] lg:group-data-[admin-sidebar-collapsed=true]/admin-sidebar:pl-[70px]">
        <header class="sticky top-0 z-10 flex h-[70px] items-center justify-between gap-4 border-b border-zinc-200 bg-white px-4 sm:px-6 dark:border-zinc-800 dark:bg-zinc-900">
            <button type="button" x-ref="navigationToggle" aria-label="Alihkan navigasi" aria-controls="admin-navigation"
                :aria-expanded="isDesktop ? !desktopCollapsed : mobileOpen"
                @click="toggleNavigation()"
                class="grid size-10 place-items-center rounded-lg text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800">
                <x-icon name="menu" class="size-5" />
            </button>

            <div class="flex min-w-0 items-center gap-1 sm:gap-2">
                <button type="button" aria-label="Mode gelap" :aria-pressed="theme === 'dark'" @click="toggleTheme()"
                    class="grid size-9 shrink-0 place-items-center rounded-full text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800">
                    <x-icon name="moon" class="size-[18px] dark:hidden" />
                    <x-icon name="sun" class="hidden size-[18px] dark:block" />
                </button>

                <a href="{{ route('profile.edit') }}" aria-label="Pengaturan profil" title="Pengaturan profil"
                    class="grid size-9 shrink-0 place-items-center rounded-full text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800">
                    <x-icon name="settings" />
                </a>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button" aria-label="Menu akun {{ auth()->user()->name }}, {{ auth()->user()->email }}"
                            title="{{ auth()->user()->email }}"
                            :aria-expanded="open"
                            class="flex max-w-[45vw] items-center gap-2 rounded-md px-2 py-1 text-start hover:bg-zinc-100 sm:max-w-xs dark:hover:bg-zinc-800">
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ auth()->user()->name }}</span>
                                <span class="block truncate text-sm text-zinc-500 dark:text-zinc-400">{{ auth()->user()->email }}</span>
                            </span>
                            <x-icon name="chevron-down" class="size-4 text-zinc-500 motion-safe:transition-transform dark:text-zinc-400" ::class="{ 'rotate-180': open }" />
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profil</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full px-4 py-2 text-start text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800">
                                Keluar
                            </button>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        </header>

        <main class="flex-1 px-4 py-6 sm:px-6 sm:py-6">
            @isset($header)
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    {{ $header }}
                </div>
            @endisset

            {{ $slot }}
        </main>

        <footer class="border-t border-zinc-200 px-4 py-5 text-sm text-zinc-500 sm:px-8 dark:border-zinc-800 dark:text-zinc-400">
            &copy; {{ now()->year }} StrokeDetect
        </footer>
    </div>
</div>
