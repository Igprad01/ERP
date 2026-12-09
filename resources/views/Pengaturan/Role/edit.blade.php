<x-layouts::tailadmin title="Edit Role">
    <x-card-table>
        <div class="mb-6 border-b border-gray-200 pb-4 dark:border-gray-800">
            <h1 class="text-xl font-bold text-gray-800 dark:text-white">Edit Role</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $role->name }} &mdash; centang menu yang
                boleh dilihat.</p>
        </div>

        <form action="{{ route('role.update', $role->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Nama
                    Role</label>
                <input type="text" name="name" id="name" value="{{ old('name', $role->name) }}" maxlength="255"
                    required
                    class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                @error('name')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="deskripsi"
                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="3" maxlength="255" required
                    class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">{{ old('deskripsi', $role->deskripsi) }}</textarea>
                @error('deskripsi')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            @php
                $selected = old('permissions', $role->permissions ?? []);
            @endphp

            <div>
                <span class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Akses Menu</span>
                <div class="mt-1 grid grid-cols-1 gap-2 sm:grid-cols-2">
                    @foreach (\App\Models\Role::PERMISSIONS as $key => $label)
                        <label
                            class="flex items-center gap-2 rounded-lg border border-gray-300 px-3 py-2.5 text-sm transition hover:border-brand-500 dark:border-gray-700">
                            <input type="checkbox" name="permissions[]" value="{{ $key }}"
                                @checked(in_array($key, $selected, true))
                                class="size-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500">
                            <span class="text-gray-700 dark:text-gray-300">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                @error('permissions.*')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div
                class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-4 sm:flex-row sm:justify-end dark:border-gray-800">
                <a href="{{ route('role') }}"
                    class="w-full px-4 py-2.5 text-center text-sm font-medium text-gray-600 transition hover:text-gray-900 sm:w-auto dark:text-gray-400 dark:hover:text-white">
                    Batal
                </a>
                <button type="submit"
                    class="w-full cursor-pointer rounded-lg bg-brand-500 px-5 py-2.5 text-center text-sm font-medium text-white shadow-sm transition hover:bg-brand-600 sm:w-auto">
                    Update
                </button>
            </div>
        </form>
    </x-card-table>
</x-layouts::tailadmin>
