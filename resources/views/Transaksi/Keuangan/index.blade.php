<x-layouts::tailadmin title="Keuangan">
    <x-card-table x-data="{
        openSaldo() {
            this.$refs.saldoDialog.showModal();
        },
    }">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-800 dark:text-white">Keuangan</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $user->name }} &mdash; catatan pemasukan
                    dan pengeluaran.</p>
            </div>
            <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
                <button type="button" @click="openSaldo()"
                    class="flex-1 rounded-lg border border-gray-300 px-4 py-2 text-center text-sm font-medium text-gray-700 transition hover:bg-gray-50 sm:flex-none dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                    {{ $user->saldo_awal === null ? 'Atur Saldo Awal' : 'Edit Saldo Awal' }}
                </button>
                <a href="{{ route('finansial.create') }}"
                    class="flex-1 rounded-lg bg-brand-500 px-4 py-2 text-center text-sm font-medium text-white transition hover:bg-brand-600 sm:flex-none">
                    Tambah Transaksi
                </a>
            </div>
        </div>

        @if ($user->saldo_awal === null)
            <div
                class="mb-6 flex flex-col gap-3 rounded-xl border border-dashed border-gray-300 p-6 text-center sm:flex-row sm:items-center sm:justify-between dark:border-gray-700">
                <p class="text-sm font-bold text-gray-500 dark:text-gray-400">Saldo awal belum diatur. Isi dulu
                    sebelum mencatat transaksi.</p>
                <button type="button" @click="openSaldo()"
                    class="inline-flex w-full items-center justify-center rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600 sm:w-auto">
                    Isi Saldo Awal
                </button>
            </div>
        @endif

        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-brand-200 bg-brand-50 p-4 dark:border-brand-500/30 dark:bg-brand-500/10">
                <p class="text-xs uppercase text-brand-600 dark:text-brand-400">Saldo Saat Ini</p>
                <p class="mt-2 text-lg font-bold text-brand-700 dark:text-brand-300">Rp
                    {{ number_format($user->saldo, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-brand-600 dark:text-brand-400">
                    {{ $user->saldo_awal === null ? 'Saldo awal belum diatur' : 'Saldo awal: Rp ' . number_format($user->saldo_awal, 0, ',', '.') }}
                </p>
            </div>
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
        </div>

        {{-- filter nanti diperbaiki --}}
        <form method="GET" action="{{ route('finansial') }}" class="mb-6 flex flex-wrap items-end gap-3">
            <div class="w-full sm:w-auto">
                <label for="transaksi_type"
                    class="mb-1 block text-xs font-medium text-gray-700 dark:text-gray-300">Tipe</label>
                <select name="transaksi_type" id="transaksi_type"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 sm:w-auto dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="">Semua</option>
                </select>
            </div>
            <div class="w-full sm:w-auto">
                <label for="bulan"
                    class="mb-1 block text-xs font-medium text-gray-700 dark:text-gray-300">Bulan</label>
                <select name="bulan" id="bulan"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 sm:w-auto dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    <option value="">Semua</option>
                </select>
            </div>
            <div class="w-full sm:w-auto">
                <label for="tahun"
                    class="mb-1 block text-xs font-medium text-gray-700 dark:text-gray-300">Tahun</label>
                <select name="tahun" id="tahun"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 sm:w-auto dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                    @for ($y = now()->year; $y >= now()->year - 5; $y--)
                        <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>
                            {{ $y }}</option>
                    @endfor
                </select>
            </div>
            <button type="submit"
                class="w-full cursor-pointer rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600 sm:w-auto">
                Filter
            </button>
            <a href="{{ route('finansial') }}"
                class="w-full px-3 py-2 text-center text-sm font-medium text-gray-500 transition hover:text-gray-900 sm:w-auto dark:text-gray-400 dark:hover:text-white">
                Reset
            </a>
        </form>

        {{-- Mobile: kartu --}}
        <div class="space-y-3 md:hidden">
            @forelse ($finansials as $item)
                <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $item->transaksi_date?->format('d M Y') ?? '-' }}</p>
                            <p class="mt-0.5 truncate font-medium text-gray-900 dark:text-white">
                                {{ $item->category?->nama ?? '-' }}</p>
                            <p class="mt-0.5 truncate text-xs text-gray-400">{{ $item->trip?->label() ?? '-' }}</p>
                            <p class="mt-0.5 truncate text-xs text-gray-400">{{ $item->reference_number }}</p>
                        </div>
                        <div class="shrink-0 text-right">
                            <p class="font-semibold text-gray-900 dark:text-white">Rp
                                {{ number_format($item->total_cost, 0, ',', '.') }}</p>
                            <span @class([
                                'mt-1 inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500' =>
                                    $item->status?->value === 'Done',
                                'bg-warning-50 text-warning-500 dark:bg-warning-500/15 dark:text-warning-500' =>
                                    $item->status?->value === 'Pending',
                                'bg-error-50 text-error-500 dark:bg-error-500/15 dark:text-error-500' =>
                                    $item->status?->value === 'Batal',
                                'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' =>
                                    $item->status?->value === 'Belum Dijalankan',
                            ])>{{ $item->status?->value ?? '-' }}</span>
                        </div>
                    </div>
                    <div
                        class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-gray-100 pt-3 dark:border-gray-800">
                        <span @class([
                            'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                            'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500' =>
                                $item->transaksi_type?->value === 'income',
                            'bg-error-50 text-error-500 dark:bg-error-500/15 dark:text-error-500' =>
                                $item->transaksi_type?->value === 'expense',
                        ])>{{ $item->transaksi_type?->label() ?? '-' }}</span>
                        <div class="flex items-center gap-1">
                            @if ($item->transaksi_type?->value === 'expense')
                                <a href="{{ route('finansial.detail', $item->id) }}"
                                    class="p-2 text-brand-500 hover:text-brand-600"
                                    aria-label="Detail {{ $item->reference_number }}">
                                    <x-heroicon-o-document-text class="h-5 w-5" />
                                </a>
                            @endif
                            <a href="{{ route('finansial.edit', $item->id) }}"
                                class="p-2 text-warning-500 hover:text-warning-600"
                                aria-label="Edit {{ $item->reference_number }}">
                                <x-heroicon-o-pencil-square class="h-5 w-5" />
                            </a>
                            <form action="{{ route('finansial.destroy', $item->id) }}" method="POST"
                                onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cursor-pointer p-2 text-error-500 hover:text-error-600"
                                    aria-label="Hapus {{ $item->reference_number }}">
                                    <x-heroicon-o-trash class="h-5 w-5" />
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="rounded-xl border border-dashed border-gray-200 py-8 text-center text-sm text-gray-400 dark:border-gray-700">
                    Belum ada data transaksi</p>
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
                        <th class="px-4 py-3 text-right">Nominal</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($finansials as $item)
                        <tr>
                            <td class="px-4 py-3">{{ $loop->iteration }}</td>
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
                            <td class="px-4 py-3 text-right">Rp {{ number_format($item->total_cost, 0, ',', '.') }}
                            </td>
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
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    @if ($item->transaksi_type?->value === 'expense')
                                        <a href="{{ route('finansial.detail', $item->id) }}"
                                            class="text-brand-500 hover:text-brand-600 p-1"
                                            aria-label="Detail {{ $item->reference_number }}">
                                            <x-heroicon-o-document-text class="h-4 w-4" />
                                        </a>
                                    @endif
                                    <a href="{{ route('finansial.edit', $item->id) }}"
                                        class="text-warning-500 hover:text-warning-600 p-1"
                                        aria-label="Edit {{ $item->reference_number }}">
                                        <x-heroicon-o-pencil-square class="h-4 w-4" />
                                    </a>
                                    <form action="{{ route('finansial.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Hapus transaksi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="cursor-pointer text-error-500 hover:text-error-600 p-1"
                                            aria-label="Hapus {{ $item->reference_number }}">
                                            <x-heroicon-o-trash class="h-4 w-4" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-8 text-center text-gray-400">Belum ada data transaksi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $finansials->links() }}
        </div>

        @include('Transaksi.Keuangan.saldo')
    </x-card-table>
</x-layouts::tailadmin>
