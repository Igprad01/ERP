<x-layouts::tailadmin title="Laporan Trip">
    <x-card-table>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-800 dark:text-white">Laporan Trip</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ auth()->user()->name }} &mdash; rekap
                    estimasi dan realisasi per trip.</p>
            </div>
            <div class="flex items-center gap-2 print:hidden">
                <a href="{{ route('laporan.trip.export', request()->query()) }}"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                    Export CSV
                </a>
                <button type="button" onclick="window.print()"
                    class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600">
                    Print
                </button>
            </div>
        </div>

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                <p class="text-xs uppercase text-gray-500 dark:text-gray-400">Jumlah Trip</p>
                <p class="mt-2 text-lg font-bold text-gray-900 dark:text-white">{{ $rekap['trip'] }}</p>
            </div>
            <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                <p class="text-xs uppercase text-gray-500 dark:text-gray-400">Total Estimasi</p>
                <p class="mt-2 text-lg font-bold text-gray-900 dark:text-white">Rp
                    {{ number_format($rekap['estimasi'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                <p class="text-xs uppercase text-gray-500 dark:text-gray-400">Total Realisasi</p>
                <p class="mt-2 text-lg font-bold text-error-500">Rp
                    {{ number_format($rekap['realisasi'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                <p class="text-xs uppercase text-gray-500 dark:text-gray-400">Total Sisa</p>
                <p @class([
                    'mt-2 text-lg font-bold',
                    'text-success-600 dark:text-success-500' => $rekap['sisa'] >= 0,
                    'text-error-500' => $rekap['sisa'] < 0,
                ])>Rp {{ number_format($rekap['sisa'], 0, ',', '.') }}</p>
            </div>
        </div>
        <p class="mb-6 text-xs text-gray-400 dark:text-gray-500">Realisasi hanya menghitung transaksi pengeluaran
            berstatus Done. Periode difilter berdasarkan tanggal mulai trip.</p>

        <form method="GET" action="{{ route('laporan.trip') }}" class="mb-6 flex flex-wrap items-end gap-3 print:hidden">
            <div class="w-full sm:w-auto">
                <label for="bulan"
                    class="mb-1 block text-xs font-medium text-gray-700 dark:text-gray-300">Bulan</label>
                <select name="bulan" id="bulan"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 sm:w-auto dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="">Semua</option>
                    @foreach (range(1, 12) as $m)
                        <option value="{{ $m }}" @selected((string) request('bulan') === (string) $m)>
                            {{ \Illuminate\Support\Carbon::create(2000, $m, 1)->locale('id')->isoFormat('MMMM') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="w-full sm:w-auto">
                <label for="tahun"
                    class="mb-1 block text-xs font-medium text-gray-700 dark:text-gray-300">Tahun</label>
                <select name="tahun" id="tahun"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 sm:w-auto dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="">Semua</option>
                    @for ($y = now()->year; $y >= now()->year - 5; $y--)
                        <option value="{{ $y }}" @selected((string) request('tahun') === (string) $y)>
                            {{ $y }}</option>
                    @endfor
                </select>
            </div>
            <button type="submit"
                class="w-full cursor-pointer rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600 sm:w-auto">
                Filter
            </button>
            <a href="{{ route('laporan.trip') }}"
                class="w-full px-3 py-2 text-center text-sm font-medium text-gray-500 transition hover:text-gray-900 sm:w-auto dark:text-gray-400 dark:hover:text-white">
                Reset
            </a>
        </form>

        {{-- Mobile: daftar --}}
        <div class="divide-y divide-gray-100 md:hidden dark:divide-gray-800">
            @forelse ($trips as $item)
                <div class="py-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-gray-800 dark:text-white/90">#{{ $item->id }} &mdash;
                                {{ $item->lokasi ?? '-' }}</p>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                {{ $item->tanggal_mulai?->format('d M Y') ?? '-' }} &ndash;
                                {{ $item->tanggal_akhir?->format('d M Y') ?? '-' }} &bull;
                                {{ $item->activities_count }} aktivitas</p>
                        </div>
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
                        ])>{{ $item->status?->value ?? '-' }}</span>
                    </div>
                    <dl class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-gray-500 dark:text-gray-400">
                        <div>
                            <dt class="inline">Estimasi:</dt>
                            <dd class="inline font-medium text-gray-700 dark:text-gray-300">
                                {{ $item->estimasi_anggaran !== null ? 'Rp ' . number_format($item->estimasi_anggaran, 0, ',', '.') : '-' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="inline">Realisasi:</dt>
                            <dd class="inline font-medium">
                                <a href="{{ route('laporan.keuangan', ['trip_id' => $item->id]) }}"
                                    class="text-brand-500 hover:underline">
                                    Rp {{ number_format($item->RealisasiTrip(), 0, ',', '.') }}
                                </a>
                            </dd>
                        </div>
                        <div>
                            <dt class="inline">Sisa:</dt>
                            <dd @class([
                                'inline font-medium',
                                'text-gray-400' => $item->SisaEstimasi() === null,
                                'text-error-500' => $item->SisaEstimasi() !== null && $item->SisaEstimasi() < 0,
                                'text-success-600 dark:text-success-500' =>
                                    $item->SisaEstimasi() !== null && $item->SisaEstimasi() >= 0,
                            ])>
                                {{ $item->SisaEstimasi() !== null ? 'Rp ' . number_format($item->SisaEstimasi(), 0, ',', '.') : '-' }}
                            </dd>
                        </div>
                    </dl>
                </div>
            @empty
                <p class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">Belum ada data trip</p>
            @endforelse
        </div>

        {{-- Desktop: tabel --}}
        <div class="hidden overflow-x-auto md:block">
            <table class="w-full min-w-[800px] text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="whitespace-nowrap bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Lokasi</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Estimasi</th>
                        <th class="px-4 py-3 text-right">Realisasi</th>
                        <th class="px-4 py-3 text-right">Sisa</th>
                        <th class="px-4 py-3 text-right">Aktivitas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($trips as $item)
                        <tr>
                            <td class="px-4 py-3">{{ $trips->firstItem() + $loop->index }}</td>
                            <td class="px-4 py-3">
                                {{ $item->tanggal_mulai?->format('d M Y') ?? '-' }}
                                &ndash; {{ $item->tanggal_akhir?->format('d M Y') ?? '-' }}
                            </td>
                            <td class="px-4 py-3">{{ $item->lokasi ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span @class([
                                    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                    'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500' =>
                                        $item->status?->value === 'Done',
                                    'bg-warning-50 text-warning-500 dark:bg-warning-500/15 dark:text-warning-500' =>
                                        $item->status?->value === 'Pending',
                                    'bg-error-50 text-error-500 dark:bg-error-500/15 dark:text-error-500' =>
                                        $item->status?->value === 'Batal',
                                    'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' =>
                                        $item->status?->value === 'Belum Dijalankan',
                                ])>{{ $item->status?->value ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                {{ $item->estimasi_anggaran !== null ? 'Rp ' . number_format($item->estimasi_anggaran, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('laporan.keuangan', ['trip_id' => $item->id]) }}"
                                    class="text-brand-500 hover:underline">
                                    Rp {{ number_format($item->RealisasiTrip(), 0, ',', '.') }}
                                </a>
                            </td>
                            <td @class([
                                'px-4 py-3 text-right font-medium',
                                'text-gray-400' => $item->SisaEstimasi() === null,
                                'text-error-500' =>
                                    $item->SisaEstimasi() !== null && $item->SisaEstimasi() < 0,
                                'text-success-600 dark:text-success-500' =>
                                    $item->SisaEstimasi() !== null && $item->SisaEstimasi() >= 0,
                            ])>
                                {{ $item->SisaEstimasi() !== null ? 'Rp ' . number_format($item->SisaEstimasi(), 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-4 py-3 text-right">{{ $item->activities_count }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-400">Belum ada data trip</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 print:hidden">
            {{ $trips->links() }}
        </div>
    </x-card-table>
</x-layouts::tailadmin>
