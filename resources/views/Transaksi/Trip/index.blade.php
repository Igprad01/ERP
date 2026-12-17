<x-layouts::tailadmin title="Trip">
    <x-card-table>
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-xl font-bold text-gray-800 dark:text-white">Trip List</h1>
            <a href="{{ route('Trip.tambah') }}"
                class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600">
                Tambah
            </a>
        </div>

        {{-- Mobile: kartu --}}
        <div class="space-y-3 md:hidden">
            @forelse ($trip as $item)
                <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="truncate font-medium text-gray-900 dark:text-white">{{ $item->aktivitas }}</p>
                                <span @class([
                                    'inline-flex shrink-0 items-center rounded-full px-2 py-0.5 text-xs font-medium',
                                    'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500' =>
                                        $item->status?->value === 'Done',
                                    'bg-warning-50 text-warning-500 dark:bg-warning-500/15 dark:text-warning-500' =>
                                        $item->status?->value === 'Pending',
                                    'bg-error-50 text-error-500 dark:bg-error-500/15 dark:text-error-500' =>
                                        $item->status?->value === 'Batal',
                                    'bg-gray-100 text-gray-600 dark:bg-white/5 dark:text-gray-400' =>
                                        $item->status?->value === 'Belum Dijalankan',
                                    'bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-500' =>
                                        $item->status?->value === 'Masih dijalankan',
                                ])>{{ $item->status?->value ?? '-' }}</span>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                                {{ $item->tanggal_mulai->format('d M Y') }} &ndash;
                                {{ $item->tanggal_akhir->format('d M Y') }}
                            </p>
                            <p class="mt-0.5 truncate text-xs text-gray-400">{{ $item->lokasi ?? '-' }}</p>
                        </div>
                        <div class="flex shrink-0 items-center gap-1">
                            <a href="{{ route('daily_activity.create', $item->id) }}"
                                class="p-2 text-brand-500 hover:text-brand-600" aria-label="Aktivitas {{ $item->aktivitas }}">
                                <x-heroicon-o-document-text class="h-5 w-5" />
                            </a>
                            <a href="{{ route('trip.edit', $item->id) }}" class="p-2 text-warning-500 hover:text-warning-600"
                                aria-label="Edit {{ $item->aktivitas }}">
                                <x-heroicon-o-pencil-square class="h-5 w-5" />
                            </a>
                            <form action="{{ route('trip.destroy', $item->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cursor-pointer p-2 text-error-500 hover:text-error-600"
                                    title="Delete" aria-label="Hapus {{ $item->aktivitas }}">
                                    <x-heroicon-o-trash class="h-5 w-5" />
                                </button>
                            </form>
                        </div>
                    </div>
                    <dl class="mt-3 grid grid-cols-3 gap-2 border-t border-gray-100 pt-3 text-xs dark:border-gray-800">
                        <div>
                            <dt class="text-gray-400">Estimasi</dt>
                            <dd class="mt-0.5 font-medium text-gray-900 dark:text-white">
                                {{ $item->estimasi_anggaran !== null ? 'Rp ' . number_format($item->estimasi_anggaran, 0, ',', '.') : '-' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-gray-400">Realisasi</dt>
                            <dd class="mt-0.5 font-medium">
                                <a href="{{ route('finansial', ['trip_id' => $item->id]) }}"
                                    class="text-brand-500 hover:underline">
                                    Rp {{ number_format($item->realisasi ?? 0, 0, ',', '.') }}
                                </a>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-gray-400">Sisa</dt>
                            <dd @class([
                                'mt-0.5 font-medium',
                                'text-gray-400' => $item->SisaEstimasi() === null,
                                'text-error-500' =>
                                    $item->SisaEstimasi() !== null && $item->SisaEstimasi() < 0,
                                'text-success-600 dark:text-success-500' =>
                                    $item->SisaEstimasi() !== null && $item->SisaEstimasi() >= 0,
                            ])>
                                {{ $item->SisaEstimasi() !== null ? 'Rp ' . number_format($item->SisaEstimasi(), 0, ',', '.') : '-' }}
                            </dd>
                        </div>
                    </dl>
                </div>
            @empty
                <p class="rounded-xl border border-dashed border-gray-200 py-8 text-center text-sm text-gray-400 dark:border-gray-700">
                    Belum ada data trip</p>
            @endforelse
        </div>

        {{-- Desktop: tabel --}}
        <div class="hidden overflow-x-auto md:block">
            <table class="w-full min-w-[900px] text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="whitespace-nowrap bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th scope="col" class="px-6 py-3">No</th>
                        <th scope="col" class="px-6 py-3">Tanggal Mulai</th>
                        <th scope="col" class="px-6 py-3">Tanggal Berakhir</th>
                        <th scope="col" class="px-6 py-3"> Aktivitas</th>
                        <th scope="col" class="px-6 py-3">Lokasi</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3 text-right">Estimasi</th>
                        <th scope="col" class="px-6 py-3 text-right">Realisasi</th>
                        <th scope="col" class="px-6 py-3 text-right">Sisa</th>
                        <th scope="col" class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach ($trip as $item)
                        <tr>
                            <td class="px-6 py-3">{{ $item->id }}</td>
                            <td class="px-6 py-3">{{ $item->tanggal_mulai->format('l, d F Y') }}</td>
                            <td class="px-6 py-3">{{ $item->tanggal_akhir->format('l, d F Y') }}</td>
                            <td class="px-6 py-3">{{ $item->aktivitas }}</td>
                            <td class="px-6 py-3">{{ $item->lokasi }}</td>
                            <td class="px-6 py-3">
                                <span @class([
                                    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                    'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500' =>
                                        $item->status?->value === 'Done',
                                    'bg-warning-50 text-warning-500 dark:bg-warning-500/15 dark:text-warning-500' =>
                                        $item->status?->value === 'Pending',
                                    'bg-error-50 text-error-500 dark:bg-error-500/15 dark:text-error-500' =>
                                        $item->status?->value === 'Batal',
                                    'bg-gray-100 text-gray-600 dark:bg-white/5 dark:text-gray-400' =>
                                        $item->status?->value === 'Belum Dijalankan',
                                    'bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-500' =>
                                        $item->status?->value === 'Masih dijalankan',
                                ])>{{ $item->status?->value ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-3 text-right">
                                {{ $item->estimasi_anggaran !== null ? 'Rp ' . number_format($item->estimasi_anggaran, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-6 py-3 text-right">
                                <a href="{{ route('finansial', ['trip_id' => $item->id]) }}"
                                    class="text-brand-500 hover:underline">
                                    Rp {{ number_format($item->realisasi ?? 0, 0, ',', '.') }}
                                </a>
                            </td>
                            <td @class([
                                'px-6 py-3 text-right font-medium',
                                'text-gray-400' => $item->SisaEstimasi() === null,
                                'text-error-500' =>
                                    $item->SisaEstimasi() !== null && $item->SisaEstimasi() < 0,
                                'text-success-600 dark:text-success-500' =>
                                    $item->SisaEstimasi() !== null && $item->SisaEstimasi() >= 0,
                            ])>
                                {{ $item->sisaestimasi() !== null ? 'Rp ' . number_format($item->sisaestimasi(), 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-6 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('daily_activity.create', $item->id) }}"
                                        class="text-brand-500 hover:text-brand-600 p-1"><x-heroicon-o-document-text
                                            class="h-4 w-4" /></a>
                                    <a href="{{ route('trip.edit', $item->id) }}"
                                        class="text-warning-500 hover:text-warning-600 p-1">
                                        <x-heroicon-o-pencil-square class="h-4 w-4" /></a>
                                    <form action="{{ route('trip.destroy', $item->id) }}" method="POST"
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
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-card-table>
</x-layouts::tailadmin>
