<x-layouts::tailadmin title="Category">
    <x-card-table>
        {{-- Header --}}
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-xl font-bold text-gray-800 dark:text-white">Category List</h1>
            <a href="{{ route('category.create') }}"
                class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600">
                Tambah
            </a>
        </div>

        {{-- Mobile: kartu --}}
        <div class="space-y-3 md:hidden">
            @forelse ($viewkategori as $item)
                <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-gray-900 dark:text-white">{{ $item->nama }}</p>
                            <span
                                class="mt-1 inline-flex rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                {{ $item->tipe ? ucfirst($item->tipe) : 'Semua' }}
                            </span>
                        </div>
                        <div class="flex shrink-0 items-center gap-1">
                            <a href="{{ route('category.edit', $item->id) }}"
                                class="p-2 text-warning-500 hover:text-warning-600" aria-label="Edit {{ $item->nama }}">
                                <x-heroicon-o-pencil-square class="h-5 w-5" />
                            </a>
                            <form action="{{ route('category.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cursor-pointer p-2 text-error-500 hover:text-error-600"
                                    title="Delete" aria-label="Hapus {{ $item->nama }}">
                                    <x-heroicon-o-trash class="h-5 w-5" />
                                </button>
                            </form>
                        </div>
                    </div>
                    @if ($item->deskripsi)
                        <p class="mt-2 line-clamp-2 text-sm text-gray-500 dark:text-gray-400">{{ $item->deskripsi }}</p>
                    @endif
                </div>
            @empty
                <p class="rounded-xl border border-dashed border-gray-200 py-8 text-center text-sm text-gray-400 dark:border-gray-700">
                    Belum ada kategori</p>
            @endforelse
        </div>

        {{-- Desktop: tabel --}}
        <div class="hidden overflow-x-auto md:block">
            <table class="w-full min-w-[400px] text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="whitespace-nowrap bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th scope="col" class="px-6 py-3">No</th>
                        <th scope="col" class="px-6 py-3">Nama Kategori</th>
                        <th scope="col" class="px-6 py-3">Tipe</th>
                        <th scope="col" class="px-6 py-3">Deskripsi</th>
                        <th scope="col" class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($viewkategori as $item)
                        <tr>
                            <td class="px-6 py-3">{{ $loop->iteration }}</td>
                            <td class="px-6 py-3">{{ $item->nama }}</td>
                            <td class="px-6 py-3">{{ $item->tipe ? ucfirst($item->tipe) : 'Semua' }}</td>
                            <td class="px-6 py-3">{{ $item->deskripsi }}</td>
                            <td class="px-6 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('category.edit', $item->id) }}"
                                        class="text-warning-500 hover:text-warning-600 p-1">
                                        <x-heroicon-o-pencil-square class="h-4 w-4" />
                                    </a>

                                    <form action="{{ route('category.destroy', $item->id) }}" method="POST"
                                        class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="cursor-pointer text-error-500 hover:text-error-600 p-1" title="Delete">
                                            <x-heroicon-o-trash class="h-4 w-4" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada kategori</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card-table>
</x-layouts::tailadmin>
