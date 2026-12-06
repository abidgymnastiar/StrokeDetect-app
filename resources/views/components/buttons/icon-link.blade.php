@props([
    'href',
    'icon',
    'label',
    'tone' => 'primary',
])

<a href="{{ $href }}" aria-label="{{ $label }}" title="{{ $label }}"
    @class([
        'grid size-8 place-items-center rounded transition-colors',
        'bg-zinc-200/80 text-zinc-600 hover:bg-blue-50 hover:text-blue-700 dark:bg-blue-600 dark:text-white dark:hover:bg-blue-500' => $tone === 'primary',
        'bg-zinc-200/80 text-zinc-600 hover:bg-red-50 hover:text-red-700 dark:bg-blue-600 dark:text-white dark:hover:bg-red-700 dark:hover:text-white' => $tone === 'danger',
    ])>
    <x-icon :name="$icon" class="size-4" />
</a>
