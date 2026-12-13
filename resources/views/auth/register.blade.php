<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" class="space-y-3.5">
        @csrf

        <div>
            <x-input-label for="name" value="Nama lengkap" class="sr-only" />
            <div class="relative">
                <svg aria-hidden="true" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0"/></svg>
                <x-text-input id="name" class="h-12 w-full rounded-xl border-slate-200 bg-white ps-12 text-sm shadow-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500" type="text" name="name" :value="old('name')" placeholder="Nama lengkap" required autofocus autocomplete="name" />
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" value="Alamat surel" class="sr-only" />
            <div class="relative">
                <svg aria-hidden="true" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                <x-text-input id="email" class="h-12 w-full rounded-xl border-slate-200 bg-white ps-12 text-sm shadow-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500" type="email" name="email" :value="old('email')" placeholder="Alamat surel" required autocomplete="username" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="Kata sandi" class="sr-only" />
            <div class="relative">
                <svg aria-hidden="true" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3"/></svg>
                <x-text-input id="password" class="h-12 w-full rounded-xl border-slate-200 bg-white ps-12 text-sm shadow-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500" type="password" name="password" placeholder="Kata sandi" required autocomplete="new-password" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi kata sandi" class="sr-only" />
            <div class="relative">
                <svg aria-hidden="true" class="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3"/><path d="m9 16 2 2 4-4"/></svg>
                <x-text-input id="password_confirmation" class="h-12 w-full rounded-xl border-slate-200 bg-white ps-12 text-sm shadow-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500" type="password" name="password_confirmation" placeholder="Konfirmasi kata sandi" required autocomplete="new-password" />
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="mt-1 inline-flex h-12 w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
            <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 8v6m3-3h-6"/></svg>
            Buat akun
        </button>
    </form>
</x-guest-layout>
