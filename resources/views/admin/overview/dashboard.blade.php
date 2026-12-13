<x-app-layout>
    <x-slot:title>Dasbor Admin</x-slot:title>

    <x-slot name="header">
        <h1 class="text-2xl font-bold tracking-tight">Dasbor Admin</h1>
    </x-slot>

    <section class="rounded-xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <h2 class="text-lg font-semibold">Selamat datang, {{ auth()->user()->name }}.</h2>
        <a href="{{ route('admin.users.index') }}" class="mt-4 inline-flex items-center gap-2 font-semibold text-blue-700 hover:underline dark:text-blue-400">
            Kelola pengguna <x-icon name="arrow-right" class="size-4" />
        </a>
    </section>
</x-app-layout>
