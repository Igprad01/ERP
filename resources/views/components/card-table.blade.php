<div
    {{ $attributes->merge(['class' => 'w-full max-w-none rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900']) }}>
    <div class="p-4 md:p-6">
        {{ $slot }}
    </div>
</div>
