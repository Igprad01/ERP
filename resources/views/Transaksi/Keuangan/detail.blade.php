<x-layouts::tailadmin title="Detail Keuangan">
    <x-card-table>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-gray-800 dark:text-white">Detail Keuangan</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $finansial->reference_number }}</p>
            </div>
            <a href="{{ route('finansial') }}"
                class="text-sm font-medium text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">Kembali</a>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-error-50 px-4 py-3 text-sm text-error-500 dark:bg-error-500/15 dark:text-error-500">
                <ul class="list-disc space-y-1 pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-3">
            <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                <p class="text-xs uppercase text-gray-500 dark:text-gray-400">Trip</p>
                @if ($finansial->trip)
                    <p class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">
                        #{{ $finansial->trip->id }} — {{ $finansial->trip->lokasi ?? '-' }}</p>
                @else
                    <form method="GET" action="{{ route('finansial.detail', $finansial->id) }}" class="mt-2">
                        <select name="trip_id" onchange="this.form.submit()"
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-brand-500 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            <option value="">— Pilih Trip —</option>
                            @foreach ($trips as $option)
                                <option value="{{ $option->id }}"
                                    {{ (int) old('trip_id', $trip?->id) === $option->id ? 'selected' : '' }}>
                                    #{{ $option->id }} — {{ $option->lokasi ?? '-' }}
                                    ({{ $option->tanggal_mulai?->format('d M Y') ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </form>
                @endif
            </div>
            <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                <p class="text-xs uppercase text-gray-500 dark:text-gray-400">Estimasi Trip</p>
                <p class="mt-2 text-lg font-bold text-gray-900 dark:text-white">
                    {{ $estimasiTrip !== null ? 'Rp ' . number_format($estimasiTrip, 0, ',', '.') : '-' }}</p>
            </div>
            <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-700">
                <p class="text-xs uppercase text-gray-500 dark:text-gray-400">Total Pengeluaran</p>
                <p class="mt-2 text-lg font-bold text-brand-600 dark:text-brand-400">
                    Rp {{ number_format($finansial->total_cost, 0, ',', '.') }}</p>
            </div>
        </div>

        <form method="POST"
            action="{{ route('finansial.breakdown', $finansial->id) }}{{ !$finansial->trip_id && $trip ? '?trip_id=' . $trip->id : '' }}"
            x-data="{
                nominal: @js(
    $activities->mapWithKeys(function ($a) use ($alokasi) {
        if ($a->status !== \App\Enums\Enums\Status::Done->value) {
            return [(string) $a->id => '0'];
        }
        $value = old('nominal.' . $a->id, $alokasi[$a->id] ?? null);
        $num = $value !== null ? (float) str_replace(',', '', (string) $value) : 0;
        return [(string) $a->id => number_format($num, 0, '', ',')];
    }),
),
                get total() {
                    return Object.values(this.nominal).reduce((sum, v) => sum + (parseFloat(String(v).replace(/\D/g, '')) || 0), 0);
                },
                get sisa() {
                    return Math.max(0, {{ (float) $estimasiTrip }} - {{ (float) $realisasiLain }} - this.total);
                },
                alokasiSisa(id) {
                    if (this.sisa <= 0) {
                        return;
                    }

                    const current = parseFloat(String(this.nominal[id] ?? '0').replace(/\D/g, '')) || 0;
                    this.nominal[id] = String(current + this.sisa).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                },
                formatRupiah(value) {
                    return 'Rp ' + (value || 0).toLocaleString('id-ID');
                }
            }">
            @csrf
            @method('PUT')
            @if (!$finansial->trip_id)
                <input type="hidden" name="trip_id" value="{{ $trip?->id }}">
            @endif

            <div class="overflow-x-auto">
                <table class="table-stack w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="whitespace-nowrap bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                        <tr>
                            <th class="px-4 py-3 w-8">No</th>
                            <th class="px-4 py-3">Aktivitas</th>
                            <th class="px-4 py-3">Trip</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 w-48 text-right">Nominal (Rp)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse ($activities as $activity)
                            <tr>
                                <td class="px-4 py-2 text-center text-xs text-gray-400" data-label="No">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2" data-label="Aktivitas">{{ $activity->nama_aktivitas }}</td>
                                <td class="px-4 py-2" data-label="Trip">#{{ $activity->trip->id }} —
                                    {{ $activity->trip->lokasi ?? '-' }}</td>
                                <td class="px-4 py-2" data-label="Status">
                                    <span @class([
                                        'inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium',
                                        'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500' =>
                                            $activity->status === 'Done',
                                        'bg-warning-50 text-warning-500 dark:bg-warning-500/15 dark:text-warning-500' =>
                                            $activity->status === 'Pending',
                                        'bg-error-50 text-error-500 dark:bg-error-500/15 dark:text-error-500' =>
                                            $activity->status === 'Batal',
                                        'bg-gray-100 text-gray-600 dark:bg-white/5 dark:text-gray-400' => in_array(
                                            $activity->status,
                                            ['Belum Dijalankan', 'Masih dijalankan', null],
                                            true),
                                    ])>{{ $activity->status ?? '-' }}</span>
                                </td>
                                @php
                                    $isDone = $activity->status === \App\Enums\Enums\Status::Done->value;
                                @endphp
                                <td class="px-4 py-2" data-label="Nominal (Rp)">
                                    @if ($isDone)
                                        <input type="text" inputmode="numeric" name="nominal[{{ $activity->id }}]"
                                            x-model="nominal[{{ $activity->id }}]"
                                            oninput="this.value = this.value.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, ',')"
                                            placeholder="0"
                                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-right text-sm text-gray-900 focus:border-brand-500 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                        <button type="button" x-on:click="alokasiSisa('{{ $activity->id }}')"
                                            x-show="sisa > 0" x-cloak
                                            class="mt-1 text-xs font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400">
                                            Alokasikan sisa estimasi
                                        </button>
                                    @else
                                        <input type="text" value="0" disabled
                                            class="w-full cursor-not-allowed rounded-lg border border-gray-200 bg-gray-100 px-3 py-2 text-right text-sm text-gray-400 dark:border-slate-800 dark:bg-slate-800/60 dark:text-gray-500">
                                        <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">
                                            Hanya aktivitas Done yang masuk pengeluaran
                                        </p>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-gray-400">
                                    {{ $trip ? 'Trip ini belum punya aktivitas' : 'Pilih trip dulu untuk menampilkan aktivitas' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div
                class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-gray-200 pt-4 dark:border-gray-800">
                <div class="space-y-1 text-sm text-gray-500 dark:text-gray-400">
                    <p>Total Rincian (menjadi pengeluaran transaksi):
                        <span class="text-lg font-bold text-gray-900 dark:text-white" x-text="formatRupiah(total)">Rp
                            0</span>
                    </p>
                    <p x-show="sisa > 0">Sisa estimasi trip:
                        <span class="font-semibold text-gray-900 dark:text-white" x-text="formatRupiah(sisa)">Rp 0</span>
                    </p>
                    <p x-show="sisa === 0" x-cloak class="text-green-600 dark:text-green-400">
                        Realisasi sudah mencapai estimasi trip.
                    </p>
                </div>
                <div class="flex w-full items-center gap-3 sm:w-auto">
                    <a href="{{ route('finansial') }}"
                        class="flex-1 px-4 py-2 text-center text-sm font-medium text-gray-600 transition hover:text-gray-900 sm:flex-none dark:text-gray-400 dark:hover:text-white">Batal</a>
                    <button type="submit"
                        class="flex-1 cursor-pointer rounded-lg bg-brand-500 px-5 py-2.5 text-center text-sm font-medium text-white shadow-sm transition hover:bg-brand-600 sm:flex-none">
                        Simpan
                    </button>
                </div>
            </div>
            <div class="mt-4">
                {{-- disini pagination --}}
            </div>
        </form>
    </x-card-table>
</x-layouts::tailadmin>
