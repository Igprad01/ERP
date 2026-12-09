<x-layouts::tailadmin title="Role">
    <x-card-table>
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-800 dark:text-white">Role</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Atur menu yang tampil untuk tiap role.</p>
            </div>
            <a href="{{ route('role.create') }}"
                class="w-full rounded-lg bg-brand-500 px-4 py-2 text-center text-sm font-medium text-white transition hover:bg-brand-600 sm:w-auto">
                Tambah
            </a>
        </div>

        {{-- Mobile: daftar --}}
        <div class="divide-y divide-gray-100 md:hidden dark:divide-gray-800">
            @forelse ($roles as $role)
                <div class="flex items-start justify-between gap-3 py-4">
                    <div class="min-w-0">
                        <p class="truncate font-medium text-gray-800 dark:text-white/90">{{ $role->name }}</p>
                        <p class="mt-1 line-clamp-2 text-xs text-gray-500 dark:text-gray-400">
                            {{ $role->deskripsi }}</p>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            {{ count($role->permissions ?? []) }}/{{ count(\App\Models\Role::PERMISSIONS) }} menu
                            &bull; {{ $role->users_count }} akun</p>
                    </div>
                    <div class="flex shrink-0 items-center gap-1">
                        <a href="{{ route('role.edit', $role->id) }}"
                            class="p-2 text-warning-500 hover:text-warning-600" aria-label="Edit {{ $role->name }}">
                            <x-heroicon-o-pencil-square class="h-5 w-5" />
                        </a>
                        <form action="{{ route('role.destroy', $role->id) }}" method="POST"
                            onsubmit="return confirm('Hapus role ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="cursor-pointer p-2 text-error-500 hover:text-error-600"
                                aria-label="Hapus {{ $role->name }}">
                                <x-heroicon-o-trash class="h-5 w-5" />
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">Belum ada role</p>
            @endforelse
        </div>

        {{-- Desktop: tabel --}}
        <div class="hidden overflow-x-auto md:block">
            <table class="w-full min-w-[720px] text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="whitespace-nowrap bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Deskripsi</th>
                        <th class="px-4 py-3">Akses Menu</th>
                        <th class="px-4 py-3">Akun</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($roles as $role)
                        <tr>
                            <td class="px-4 py-3">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 font-medium text-gray-700 dark:text-gray-300">{{ $role->name }}</td>
                            <td class="px-4 py-3">{{ $role->deskripsi }}</td>
                            <td class="px-4 py-3">
                                {{ count($role->permissions ?? []) }}/{{ count(\App\Models\Role::PERMISSIONS) }} menu
                            </td>
                            <td class="px-4 py-3">{{ $role->users_count }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('role.edit', $role->id) }}"
                                        class="text-warning-500 hover:text-warning-600 p-1"
                                        aria-label="Edit {{ $role->name }}">
                                        <x-heroicon-o-pencil-square class="h-4 w-4" />
                                    </a>
                                    <form action="{{ route('role.destroy', $role->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus role ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="cursor-pointer text-error-500 hover:text-error-600 p-1"
                                            aria-label="Hapus {{ $role->name }}">
                                            <x-heroicon-o-trash class="h-4 w-4" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-400">Belum ada role</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card-table>
</x-layouts::tailadmin>
