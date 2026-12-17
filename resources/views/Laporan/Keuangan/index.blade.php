<x-layouts::tailadmin title="Laporan Keuangan">
    <x-card-table>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-800 dark:text-white">Laporan Keuangan</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ auth()->user()->name }} &mdash; rekap
                    pemasukan dan pengeluaran.</p>
            </div>
            <div class="flex items-center gap-2 print:hidden">
                <a href="{{ route('laporan.keuangan.export', request()->query()) }}"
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
                <p class="text-xs uppercase text-gray-500 dark:text-gray-400">Pemasukan</p>
                <p class="mt-2 text-lg font-bold text-success-600 dark:text-success-500">Rp
                    {{ number_format($summary['income'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                <p class="text-xs uppercase text-gray-500 dark:text-gray-400">Pengeluaran</p>
                <p class="mt-2 text-lg font-bold text-error-500">Rp
                    {{ number_format($summary['expense'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                <p class="text-xs uppercase text-gray-500 dark:text-gray-400">Selisih</p>
                <p class="mt-2 text-lg font-bold text-gray-900 dark:text-white">Rp
                    {{ number_format($summary['balance'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                <p class="text-xs uppercase text-gray-500 dark:text-gray-400">Jumlah Transaksi</p>
                <p class="mt-2 text-lg font-bold text-gray-900 dark:text-white">{{ $finansials->total() }}</p>
            </div>
        </div>
        <p class="mb-6 text-xs text-gray-400 dark:text-gray-500">Rekap pemasukan, pengeluaran, dan selisih hanya
            menghitung transaksi berstatus Done.</p>

        <form method="GET" action="{{ route('laporan.keuangan') }}"
            class="mb-6 flex flex-wrap items-end gap-3 print:hidden">
            <div class="w-full sm:w-auto">
                <label for="transaksi_type"
                    class="mb-1 block text-xs font-medium text-gray-700 dark:text-gray-300">Tipe</label>
                <select name="transaksi_type" id="transaksi_type"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 sm:w-auto dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="">Semua</option>
                    @foreach (\App\Enums\Enums\TransaksiType::cases() as $tipe)
                        <option value="{{ $tipe->value }}" @selected(request('transaksi_type') === $tipe->value)>
                            {{ $tipe->label() }}</option>
                    @endforeach
                </select>
            </div>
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
            <div class="w-full sm:w-auto">
                <label for="trip_id"
                    class="mb-1 block text-xs font-medium text-gray-700 dark:text-gray-300">Trip</label>
                <select name="trip_id" id="trip_id"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 sm:w-auto dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="">Semua Trip</option>
                    @foreach ($trips as $trip)
                        <option value="{{ $trip->id }}" @selected((string) request('trip_id') === (string) $trip->id)>
                            #{{ $trip->id }} &mdash; {{ $trip->lokasi ?? '-' }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit"
                class="w-full cursor-pointer rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600 sm:w-auto">
                Filter
            </button>
            <a href="{{ route('laporan.keuangan') }}"
                class="w-full px-3 py-2 text-center text-sm font-medium text-gray-500 transition hover:text-gray-900 sm:w-auto dark:text-gray-400 dark:hover:text-white">
                Reset
            </a>
        </form>

        {{-- Mobile: daftar --}}
        <div class="divide-y divide-gray-100 md:hidden dark:divide-gray-800">
            @forelse ($finansials as $item)
                <div class="flex items-start justify-between gap-3 py-4">
                    <div class="min-w-0">
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ $item->transaksi_date?->format('d M Y') ?? '-' }}</p>
                        <p class="mt-1 truncate font-medium text-gray-800 dark:text-white/90">
                            {{ $item->category?->nama ?? '-' }}</p>
                        <p class="mt-1 truncate text-xs text-gray-500 dark:text-gray-400">
                            {{ $item->trip?->label() ?? '-' }} &bull; {{ $item->reference_number }}</p>
                        <span @class([
                            'mt-2 inline-flex items-center gap-1.5 text-xs',
                            'text-success-600 dark:text-success-500' =>
                                $item->transaksi_type?->value === 'income',
                            'text-error-500' => $item->transaksi_type?->value === 'expense',
                        ])>
                            <span @class([
                                'size-1.5 rounded-full',
                                'bg-success-500' => $item->transaksi_type?->value === 'income',
                                'bg-error-500' => $item->transaksi_type?->value === 'expense',
                            ])></span>
                            {{ $item->transaksi_type?->label() ?? '-' }}
                        </span>
                    </div>
                    <div class="shrink-0 text-right">
                        <p class="font-semibold text-gray-800 dark:text-white/90">Rp
                            {{ number_format($item->total_cost, 0, ',', '.') }}</p>
                        @if (! $item->trip_id)
                            <span @class([
                                'mt-1 inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium',
                                'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500' =>
                                    $item->status?->value === 'Done',
                                'bg-warning-50 text-warning-500 dark:bg-warning-500/15 dark:text-warning-500' =>
                                    $item->status?->value === 'Pending',
                                'bg-error-50 text-error-500 dark:bg-error-500/15 dark:text-error-500' =>
                                    $item->status?->value === 'Batal',
                                'bg-gray-100 text-gray-600 dark:bg-white/5 dark:text-gray-400' =>
                                    $item->status?->value === 'Belum Dijalankan',
                            ])>{{ $item->status?->value ?? '-' }}</span>
                        @endif
                    </div>
                </div>
            @empty
                <p class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">Belum ada data transaksi</p>
            @endforelse
        </div>

        {{-- Desktop: tabel --}}
        <div class="hidden overflow-x-auto md:block">
            <table class="w-full min-w-[800px] text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="whitespace-nowrap bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Ref</th>
                        <th class="px-4 py-3">Tipe</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Trip</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($finansials as $item)
                        <tr>
                            <td class="px-4 py-3">{{ $finansials->firstItem() + $loop->index }}</td>
                            <td class="px-4 py-3">{{ $item->transaksi_date?->format('d M Y') ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $item->reference_number }}</td>
                            <td class="px-4 py-3">
                                <span @class([
                                    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                    'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500' =>
                                        $item->transaksi_type?->value === 'income',
                                    'bg-error-50 text-error-500 dark:bg-error-500/15 dark:text-error-500' =>
                                        $item->transaksi_type?->value === 'expense',
                                ])>{{ $item->transaksi_type?->label() ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-3">{{ $item->category?->nama ?? '-' }}</td>
                            <td class="px-4 py-3">
                                {{ $item->trip?->label() ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                @if ($item->trip_id)
                                    <span class="text-xs text-gray-400 dark:text-gray-500">-</span>
                                @else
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
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($item->total_cost, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-400">Belum ada data transaksi
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 print:hidden">
            {{ $finansials->links() }}
        </div>
    </x-card-table>
</x-layouts::tailadmin>
