<x-layouts::tailadmin title="Tambah Akun">
    <x-card-table>
        <div class="mb-6 border-b border-gray-200 pb-4 dark:border-gray-800">
            <h1 class="text-xl font-bold text-gray-800 dark:text-white">Tambah Akun</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Role menentukan menu yang tampil untuk akun ini.</p>
        </div>

        <form action="{{ route('akun.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="name"
                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Nama</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" maxlength="255" required
                    autocomplete="name"
                    class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                @error('name')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email"
                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" maxlength="255" required
                    autocomplete="email"
                    class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                @error('email')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="role_id"
                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Role</label>
                <select name="role_id" id="role_id" required
                    class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="" disabled @selected(old('role_id') === null)>Pilih role</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" @selected((string) old('role_id') === (string) $role->id)>
                            {{ $role->name }}</option>
                    @endforeach
                </select>
                @error('role_id')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password"
                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                <input type="password" name="password" id="password" required autocomplete="new-password"
                    class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                @error('password')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation"
                    class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Konfirmasi
                    Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                    autocomplete="new-password"
                    class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
            </div>

            <div
                class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-4 sm:flex-row sm:justify-end dark:border-gray-800">
                <a href="{{ route('akun') }}"
                    class="w-full px-4 py-2.5 text-center text-sm font-medium text-gray-600 transition hover:text-gray-900 sm:w-auto dark:text-gray-400 dark:hover:text-white">
                    Batal
                </a>
                <button type="submit"
                    class="w-full cursor-pointer rounded-lg bg-brand-500 px-5 py-2.5 text-center text-sm font-medium text-white shadow-sm transition hover:bg-brand-600 sm:w-auto">
                    Simpan
                </button>
            </div>
        </form>
    </x-card-table>
</x-layouts::tailadmin>
