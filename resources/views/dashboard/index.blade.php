<x-layouts::tailadmin title="Dashboard">
    <div class="mb-6">
        <h1 class="text-xl font-bold text-gray-800 dark:text-white">Dashboard</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $user->name }} &mdash; ringkasan
            {{ now()->locale('id')->isoFormat('MMMM YYYY') }}</p>
    </div>

    <div class="mb-6 grid grid-cols-4 gap-4">
        <div class="rounded-xl border border-brand-200 bg-brand-50 p-4 dark:border-brand-500/30 dark:bg-brand-500/10">
            <p class="text-xs uppercase text-brand-600 dark:text-brand-400">Saldo Saat Ini</p>
            <p class="mt-2 text-lg font-bold text-brand-700 dark:text-brand-300">Rp
                {{ number_format($user->saldo, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-brand-600 dark:text-brand-400">Saldo awal: Rp
                {{ number_format($user->saldo_awal ?? 0, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
            <p class="text-xs uppercase text-gray-500 dark:text-gray-400">Pemasukan Bulan Ini</p>
            <p class="mt-2 text-lg font-bold text-green-600 dark:text-green-400">Rp
                {{ number_format($summary['income'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
            <p class="text-xs uppercase text-gray-500 dark:text-gray-400">Pengeluaran Bulan Ini</p>
            <p class="mt-2 text-lg font-bold text-red-600 dark:text-red-400">Rp
                {{ number_format($summary['expense'], 0, ',', '.') }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
            <p class="text-xs uppercase text-gray-500 dark:text-gray-400">Selisih Bulan Ini</p>
            <p class="mt-2 text-lg font-bold text-gray-900 dark:text-white">Rp
                {{ number_format($summary['balance'], 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-4 xl:grid-cols-2">
        <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-xs uppercase text-gray-500 dark:text-gray-400">Pengeluaran per Kategori Bulan Ini</h2>
                <a href="{{ route('finansial') }}" class="text-sm text-brand-500 hover:underline">Keuangan</a>
            </div>
            @php
                $totalKategori = $kategori->sum('total');
            @endphp
            @forelse ($kategori as $row)
                @php
                    $persen = $totalKategori > 0 ? round($row->total / $totalKategori * 100) : 0;
                @endphp
                <div class="mb-3 last:mb-0">
                    <div class="mb-1 flex items-center justify-between text-sm">
                        <span class="text-gray-700 dark:text-gray-300">{{ $row->category?->nama ?? '-' }}</span>
                        <span class="font-medium text-gray-900 dark:text-white">Rp
                            {{ number_format($row->total, 0, ',', '.') }}</span>
                    </div>
                    <div class="h-2 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                        <div class="h-2 rounded-full bg-brand-500" style="width: {{ $persen }}%"></div>
                    </div>
                </div>
            @empty
                <p class="py-8 text-center text-sm text-gray-400">Belum ada pengeluaran bulan ini.</p>
            @endforelse
        </div>

        <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-xs uppercase text-gray-500 dark:text-gray-400">Trip Terdekat</h2>
                <a href="{{ route('trip') }}" class="text-sm text-brand-500 hover:underline">Trip</a>
            </div>
            @forelse ($trips as $trip)
                @php
                    $estimasi = $trip->EstimasiTrip();
                    $realisasi = $trip->RealisasiTrip();
                    $persenTrip = $estimasi > 0 ? min(100, round($realisasi / $estimasi * 100)) : 0;
                @endphp
                <div class="mb-4 last:mb-0">
                    <div class="flex flex-wrap items-center justify-between gap-1 text-sm">
                        <span class="font-medium text-gray-900 dark:text-white">#{{ $trip->id }} &mdash;
                            {{ $trip->lokasi ?? '-' }}</span>
                        <span class="text-xs text-gray-400">
                            {{ $trip->tanggal_mulai?->format('d M Y') ?? '-' }} &ndash;
                            {{ $trip->tanggal_akhir?->format('d M Y') ?? '-' }}
                        </span>
                    </div>
                    <div
                        class="mt-1 flex flex-wrap items-center justify-between gap-1 text-xs text-gray-500 dark:text-gray-400">
                        <span>Realisasi Rp {{ number_format($realisasi, 0, ',', '.') }} / Estimasi Rp
                            {{ number_format($estimasi ?? 0, 0, ',', '.') }}</span>
                        <span>Sisa Rp {{ number_format($trip->SisaEstimasi() ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                        <div @class([
                            'h-2 rounded-full',
                            'bg-green-500' => $persenTrip < 80,
                            'bg-amber-500' => $persenTrip >= 80 && $persenTrip < 100,
                            'bg-red-500' => $persenTrip >= 100,
                        ]) style="width: {{ $persenTrip }}%"></div>
                    </div>
                </div>
            @empty
                <p class="py-8 text-center text-sm text-gray-400">Belum ada trip.</p>
            @endforelse
        </div>
    </div>

    <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-xs uppercase text-gray-500 dark:text-gray-400">Transaksi Terakhir</h2>
            <a href="{{ route('finansial') }}" class="text-sm text-brand-500 hover:underline">Lihat semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Tipe</th>
                        <th class="px-4 py-3 text-right">Nominal</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($terakhir as $item)
                        <tr>
                            <td class="px-4 py-3">{{ $item->transaksi_date?->format('d M Y') ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $item->category?->nama ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span @class([
                                    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                    'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' =>
                                        $item->transaksi_type?->value === 'income',
                                    'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' =>
                                        $item->transaksi_type?->value === 'expense',
                                ])>{{ $item->transaksi_type?->label() ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($item->total_cost, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3">
                                <span @class([
                                    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                    'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' =>
                                        $item->status?->value === 'Done',
                                    'bg-amber-100 text-amber-800 dark:bg-amber-900 dark:text-amber-300' =>
                                        $item->status?->value === 'Pending',
                                    'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' =>
                                        $item->status?->value === 'Batal',
                                    'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' =>
                                        $item->status?->value === 'Belum Dijalankan',
                                ])>{{ $item->status?->value ?? '-' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-400">Belum ada transaksi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $terakhir->links() }}
        </div>
    </div>
</x-layouts::tailadmin>
