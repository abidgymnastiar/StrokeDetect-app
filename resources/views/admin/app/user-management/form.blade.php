@php
    $readOnly = $readOnly ?? false;
    $heading = $readOnly ? 'Detail pengguna' : 'Ubah pengguna';
@endphp

<x-app-layout>
    <x-slot:title>{{ $heading }}</x-slot:title>

    <x-slot name="header">
        <h1 class="text-2xl font-bold tracking-tight">{{ $heading }}</h1>
        <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-blue-700 hover:underline dark:text-blue-400">Kembali ke daftar</a>
    </x-slot>

    <section class="max-w-2xl rounded-xl border border-zinc-200 bg-white p-5 shadow-sm sm:p-6 dark:border-zinc-800 dark:bg-zinc-900" aria-label="{{ $heading }}">
        @if ($readOnly)
            <dl class="grid gap-4 text-sm sm:grid-cols-[8rem_minmax(0,1fr)]">
                <dt class="font-semibold">Nama</dt>
                <dd class="break-all">{{ $user->name }}</dd>
                <dt class="font-semibold">Alamat surel</dt>
                <dd class="break-all">{{ $user->email }}</dd>
                <dt class="font-semibold">Dibuat</dt>
                <dd>{{ $user->created_at?->locale('id')->translatedFormat('d M Y') ?? '—' }}</dd>
            </dl>
            <a href="{{ route('admin.users.edit', $user) }}" class="mt-6 inline-flex text-sm font-semibold text-blue-700 hover:underline dark:text-blue-400">Ubah pengguna</a>
        @else
            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="grid gap-5">
                @csrf
                @method('PATCH')

                <div>
                    <x-input-label for="name" value="Nama" />
                    <x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name', $user->name)" required maxlength="255" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="email" value="Alamat surel" />
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required maxlength="255" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password" value="Kata sandi" />
                    <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password"
                        aria-describedby="password-help" />
                    <p id="password-help" class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Kosongkan untuk mempertahankan kata sandi saat ini.</p>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" value="Konfirmasi kata sandi" />
                    <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                </div>

                <button type="submit" class="justify-self-start rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800 dark:bg-blue-600 dark:hover:bg-blue-500">Simpan</button>
            </form>
        @endif
    </section>
</x-app-layout>
