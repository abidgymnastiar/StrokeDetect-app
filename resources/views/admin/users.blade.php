<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-bold">Users</h1>
        <nav aria-label="Jejak navigasi" class="hidden items-center gap-3 text-sm font-medium text-zinc-600 sm:flex dark:text-zinc-400">
            <span>StrokeDetect</span>
            <x-icon name="chevron-right" class="size-4" />
            <a href="{{ route('admin.dashboard') }}" class="hover:underline">Admin</a>
            <x-icon name="chevron-right" class="size-4" />
            <span aria-current="page">Users</span>
        </nav>
    </x-slot>

    @if (session('status'))
        <p role="status" class="mb-4 rounded-lg bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 dark:bg-emerald-950 dark:text-emerald-200">
            {{ session('status') }}
        </p>
    @endif

    <section class="overflow-hidden rounded-lg bg-white shadow-sm ring-1 ring-zinc-200/60 dark:ring-zinc-800 dark:bg-zinc-900" aria-labelledby="users-heading" x-data>
        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-5">
            <h2 id="users-heading" class="text-base font-bold">Users List</h2>
            <a href="{{ route('admin.users.create', $search !== '' ? ['q' => $search] : []) }}"
                aria-haspopup="dialog" @click.prevent="$refs.createUserDialog.showModal()" class="inline-flex items-center gap-3 rounded bg-blue-600 px-4 py-1.5 text-[13px] font-medium text-white hover:bg-blue-700 dark:bg-blue-600 dark:hover:bg-blue-500">
                <x-icon name="plus" class="size-4" /> Add user
            </a>
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}" role="search"
            class="flex flex-wrap items-center gap-2 border-y border-zinc-200 px-4 py-3 sm:px-5 dark:border-zinc-800">
            <x-input-label for="user-search" value="Cari pengguna" class="sr-only" />
            <div class="relative w-full sm:w-48">
                <button type="submit" aria-label="Cari pengguna" title="Cari pengguna"
                    class="absolute inset-y-0 start-0 grid w-9 place-items-center rounded-s text-zinc-500 hover:text-blue-600 dark:text-zinc-400">
                    <x-icon name="search" class="size-4" />
                </button>
                <input id="user-search" type="search" name="q" value="{{ $search }}" placeholder="Cari nama / email" maxlength="255"
                    class="h-8 w-full rounded border-zinc-200 bg-transparent ps-9 text-[13px] placeholder:text-zinc-400 focus:border-blue-500 focus:ring-blue-500 dark:border-zinc-700">
            </div>
            @if ($search !== '')
                <a href="{{ route('admin.users.index') }}" class="px-2 text-sm text-zinc-600 hover:underline dark:text-zinc-300">Reset</a>
            @endif
        </form>

        <div class="overflow-x-auto px-4 pb-5 sm:px-5">
            <table class="w-full min-w-[42rem] text-left text-sm">
                <thead class="border-b border-zinc-200 font-semibold text-zinc-500 dark:border-zinc-800 dark:text-zinc-300">
                    <tr>
                        <th scope="col" class="w-1/5 px-3.5 py-3">Nama</th>
                        <th scope="col" class="w-[36%] px-3.5 py-3">Email</th>
                        <th scope="col" class="px-4 py-3">Dibuat</th>
                        <th scope="col" class="px-4 py-3 text-right sm:px-5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                    @forelse ($users as $user)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                            <th scope="row" class="px-3.5 py-3 font-medium">
                                <span class="flex items-center gap-2">
                                    <span class="grid size-9 shrink-0 place-items-center rounded-full bg-blue-50 text-blue-700 dark:bg-blue-950 dark:text-blue-300" aria-hidden="true">
                                        {{ str($user->name)->substr(0, 1)->upper() }}
                                    </span>
                                    <span class="break-all">{{ $user->name }}</span>
                                </span>
                            </th>
                            <td class="break-all px-4 py-3 text-zinc-600 dark:text-zinc-300">{{ $user->email }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-zinc-600 dark:text-zinc-300">{{ $user->created_at?->locale('id')->translatedFormat('d M Y') ?? '—' }}</td>
                            <td class="px-4 py-3 sm:px-5">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.users.show', $user) }}" aria-label="Lihat {{ $user->name }}" class="grid size-8 place-items-center rounded bg-zinc-200/80 text-zinc-600 hover:bg-blue-50 hover:text-blue-700 dark:bg-blue-600 dark:text-white dark:hover:bg-blue-500" title="Lihat"><x-icon name="eye" class="size-4" /></a>
                                    <a href="{{ route('admin.users.edit', $user) }}" aria-label="Ubah {{ $user->name }}" class="grid size-8 place-items-center rounded bg-zinc-200/80 text-zinc-600 hover:bg-blue-50 hover:text-blue-700 dark:bg-blue-600 dark:text-white dark:hover:bg-blue-500" title="Ubah"><x-icon name="square-pen" class="size-4" /></a>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" x-data
                                        @submit="if (!window.confirm('Hapus pengguna ini?')) $event.preventDefault()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus {{ $user->name }}" title="Hapus" class="grid size-8 place-items-center rounded bg-zinc-200/80 text-zinc-600 hover:bg-red-50 hover:text-red-700 dark:bg-blue-600 dark:text-white dark:hover:bg-red-700 dark:hover:text-white"><x-icon name="trash" class="size-4" /></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-zinc-600 dark:text-zinc-300">Tidak ada pengguna yang ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-col gap-3 border-t border-zinc-200 px-4 py-4 text-sm text-zinc-500 sm:px-5 dark:border-zinc-800 dark:text-zinc-300">
            <p>Menampilkan <strong>{{ $users->count() }}</strong> dari <strong>{{ $users->total() }}</strong> pengguna</p>
            {{ $users->links('pagination::simple-tailwind') }}
        </div>
        @include('admin.create-user-modal', ['showCreateUser' => request()->routeIs('admin.users.create') || $errors->createUser->any()])
    </section>
</x-app-layout>
