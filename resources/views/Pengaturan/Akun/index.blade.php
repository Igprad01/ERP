<x-layouts::tailadmin title="Kelola Akun">
    <x-card-table>
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-800 dark:text-white">Kelola Akun</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Akun dan role menentukan menu yang tampil.</p>
            </div>
            <a href="{{ route('akun.create') }}"
                class="w-full rounded-lg bg-brand-500 px-4 py-2 text-center text-sm font-medium text-white transition hover:bg-brand-600 sm:w-auto">
                Tambah
            </a>
        </div>

        {{-- Mobile: daftar --}}
        <div class="divide-y divide-gray-100 md:hidden dark:divide-gray-800">
            @forelse ($users as $item)
                <div class="flex items-start justify-between gap-3 py-4">
                    <div class="min-w-0">
                        <p class="truncate font-medium text-gray-800 dark:text-white/90">
                            {{ $item->name }}
                            @if ($item->id === auth()->id())
                                <span
                                    class="ml-1 inline-flex items-center rounded-full bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">Anda</span>
                            @endif
                        </p>
                        <p class="mt-1 truncate text-xs text-gray-500 dark:text-gray-400">{{ $item->email }}</p>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Role:
                            {{ $item->role?->name ?? '-' }}</p>
                    </div>
                    <div class="flex shrink-0 items-center gap-1">
                        <a href="{{ route('akun.edit', $item->id) }}"
                            class="p-2 text-warning-500 hover:text-warning-600" aria-label="Edit {{ $item->name }}">
                            <x-heroicon-o-pencil-square class="h-5 w-5" />
                        </a>
                        @if ($item->id !== auth()->id())
                            <form action="{{ route('akun.destroy', $item->id) }}" method="POST"
                                onsubmit="return confirm('Hapus akun ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cursor-pointer p-2 text-error-500 hover:text-error-600"
                                    aria-label="Hapus {{ $item->name }}">
                                    <x-heroicon-o-trash class="h-5 w-5" />
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">Belum ada akun</p>
            @endforelse
        </div>

        {{-- Desktop: tabel --}}
        <div class="hidden overflow-x-auto md:block">
            <table class="w-full min-w-[720px] text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="whitespace-nowrap bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Role</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($users as $item)
                        <tr>
                            <td class="px-4 py-3">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 font-medium text-gray-700 dark:text-gray-300">
                                {{ $item->name }}
                                @if ($item->id === auth()->id())
                                    <span
                                        class="ml-1 inline-flex items-center rounded-full bg-brand-50 px-2 py-0.5 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">Anda</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $item->email }}</td>
                            <td class="px-4 py-3">{{ $item->role?->name ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('akun.edit', $item->id) }}"
                                        class="text-warning-500 hover:text-warning-600 p-1"
                                        aria-label="Edit {{ $item->name }}">
                                        <x-heroicon-o-pencil-square class="h-4 w-4" />
                                    </a>
                                    @if ($item->id !== auth()->id())
                                        <form action="{{ route('akun.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus akun ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="cursor-pointer text-error-500 hover:text-error-600 p-1"
                                                aria-label="Hapus {{ $item->name }}">
                                                <x-heroicon-o-trash class="h-4 w-4" />
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada akun</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card-table>
</x-layouts::tailadmin>
