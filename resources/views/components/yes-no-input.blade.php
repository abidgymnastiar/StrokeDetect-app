@props(['name'])

<div {{ $attributes->merge(['role' => 'radiogroup', 'class' => 'flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-zinc-700 sm:gap-x-6 dark:text-slate-200']) }}>
    @foreach (['Ya', 'Tidak'] as $option)
        <label class="inline-flex min-h-9 cursor-pointer items-center gap-2">
            <input type="radio" name="{{ $name }}" value="{{ $option }}"
                class="size-[18px] border-zinc-300 text-blue-600 focus:ring-blue-500 dark:border-slate-600 dark:bg-slate-950 dark:checked:bg-blue-600 dark:focus:ring-offset-slate-900">
            {{ $option }}
        </label>
    @endforeach
</div>
