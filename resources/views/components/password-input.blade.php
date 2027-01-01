@props([
    'name',
    'label',
    'id' => null,
    'required' => false,
    'autocomplete' => 'new-password',
    'placeholder' => 'Masukkan password',
    'optional' => false,
    'errorKey' => null,
])

@php
    $fieldId = $id ?? $name;
    $fieldError = $errorKey ?? $name;
@endphp

<div>
    <label for="{{ $fieldId }}"
        class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">{{ $label }}@if ($optional)
            <span class="font-normal text-gray-400">(opsional)</span>
        @endif</label>

    <div x-data="{ showPassword: false }" class="relative mt-1">
        <input type="password" :type="showPassword ? 'text' : 'password'" name="{{ $name }}"
            id="{{ $fieldId }}" placeholder="{{ $placeholder }}" @if ($required) required @endif
            autocomplete="{{ $autocomplete }}"
            class="block w-full rounded-lg border border-gray-300 bg-white py-2.5 ps-4 pe-11 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white dark:placeholder:text-gray-500">

        <button type="button" @click="showPassword = !showPassword"
            class="absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-gray-500 transition hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
            :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'">
            <svg x-show="!showPassword" width="20" height="20" viewBox="0 0 20 20" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd"
                    d="M4.638 3.577a.75.75 0 00-1.06 1.06l1.275 1.277a8.03 8.03 0 00-2.437 3.545.75.75 0 000 .487 8.019 8.019 0 0011.083 4.614l1.864 1.863a.75.75 0 101.06-1.06L4.638 3.576zm7.723 9.844l-1.914-1.913c-.14.034-.289.053-.44.053h-.015a1.858 1.858 0 01-1.803-2.312l-2.27-2.27a6.532 6.532 0 00-1.996 2.723 6.518 6.518 0 008.438 3.72zm3.716-3.719a6.516 6.516 0 01-1.257 2.03l1.061 1.06a8.012 8.012 0 001.704-2.846.75.75 0 000-.487A8.019 8.019 0 007.522 4.433l1.23a6.52 6.52 0 017.325 4.04z"
                    fill="currentColor" />
            </svg>
            <svg x-show="showPassword" width="20" height="20" viewBox="0 0 20 20" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M10 4.375C6.66039 4.375 3.78157 6.35442 2.4656 9.20764C2.2338 9.71023 2.2338 10.2899 2.4656 10.7925C3.78157 13.6458 6.66039 15.6252 10 15.6252C13.3397 15.6252 16.2185 13.6458 17.5345 10.7925C17.7663 10.2899 17.7663 9.71024 17.5345 9.20765C16.2185 6.35442 13.3397 4.375 10 4.375ZM13.0209 10C13.0209 11.6684 11.6684 13.0208 10.0001 13.0208C8.33172 13.0208 6.97925 11.6684 6.97925 10C6.97925 8.33164 8.33172 6.97917 10.0001 6.97917C11.6684 6.97917 13.0209 8.33164 13.0209 10Z"
                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="currentColor" />
            </svg>
        </button>
    </div>

    @error($fieldError)
        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
    @enderror
</div>
