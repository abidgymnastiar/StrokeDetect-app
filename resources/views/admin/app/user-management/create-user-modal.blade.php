<dialog x-ref="createUserDialog" @if ($showCreateUser) x-init="$el.showModal()" @endif
    aria-labelledby="create-user-heading"
    class="m-auto max-h-[calc(100%-2rem)] w-[calc(100%-2rem)] max-w-lg overflow-y-auto rounded-xl border border-zinc-200 bg-white p-0 text-zinc-900 shadow-xl backdrop:bg-black/45 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100">
    <header class="flex items-center justify-between gap-4 border-b border-zinc-200 px-5 py-3 dark:border-zinc-700">
        <h2 id="create-user-heading" class="text-base font-bold">Tambah pengguna</h2>
        <button type="button" aria-label="Tutup formulir tambah pengguna" @click="$refs.createUserDialog.close()"
            class="grid size-8 place-items-center rounded hover:bg-zinc-100 dark:hover:bg-zinc-800">
            <x-icon name="x" class="size-5" />
        </button>
    </header>

    <form method="POST" action="{{ route('admin.users.store') }}" class="grid gap-4 p-4">
        @csrf
        <div>
            <x-input-label for="create-user-name" value="Nama" />
            <x-text-input id="create-user-name" name="name" :value="old('name')" placeholder="Nama lengkap"
                maxlength="255" autocomplete="name" required autofocus class="mt-1.5 block w-full !shadow-none"
                :aria-invalid="$errors->createUser->has('name') ? 'true' : null" />
            <x-input-error :messages="$errors->createUser->get('name')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="create-user-email" value="Alamat surel" />
            <x-text-input id="create-user-email" name="email" type="email" :value="old('email')"
                placeholder="nama@email.com" maxlength="255" autocomplete="email" required class="mt-1.5 block w-full !shadow-none"
                :aria-invalid="$errors->createUser->has('email') ? 'true' : null" />
            <x-input-error :messages="$errors->createUser->get('email')" class="mt-1" />
        </div>

        <div>
            <x-input-label for="create-user-password" value="Kata sandi" />
            <x-text-input id="create-user-password" name="password" type="password" placeholder="Minimal 6 karakter"
                minlength="6" autocomplete="new-password" required class="mt-1.5 block w-full !shadow-none"
                :aria-invalid="$errors->createUser->has('password') ? 'true' : null" />
            <x-input-error :messages="$errors->createUser->get('password')" class="mt-1" />
        </div>

        <div class="mt-3 flex flex-wrap items-center justify-end gap-4">
            <button type="button" @click="$refs.createUserDialog.close()"
                class="rounded px-2 py-2 text-sm font-medium text-orange-700 hover:bg-orange-50 dark:text-orange-400 dark:hover:bg-zinc-800">Batal</button>
            <button type="submit" class="rounded bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 dark:bg-blue-600 dark:hover:bg-blue-500">Tambah pengguna</button>
        </div>
    </form>
</dialog>
