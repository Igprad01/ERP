<x-layouts::tailadmin title="Tambah Activity">
    <x-card-table>
        <div class="mb-6 border-b border-gray-100 pb-4 dark:border-slate-800">
            <h3 class="text-base font-bold text-gray-900 dark:text-white">Detail Trip</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-slate-400">Nama Aktivitas</label>
                <div
                    class="h-[52px] flex items-center w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm font-medium text-gray-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    {{ $trip->aktivitas ?? '-' }}
                </div>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-slate-400">Tanggal</label>
                <div
                    class="h-[52px] flex items-center w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm font-medium text-gray-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    {{ \Carbon\Carbon::parse($trip->tanggal_mulai)->format('d M Y') }}
                    &rarr;
                    {{ \Carbon\Carbon::parse($trip->tanggal_akhir)->format('d M Y') }}
                </div>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-slate-400">Lokasi</label>
                <div
                    class="h-[52px] flex items-center w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm font-medium text-gray-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    {{ $trip->lokasi ?? '-' }}
                </div>
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-slate-400">Estimasi
                    Anggaran</label>
                <div
                    class="h-[52px] flex items-center w-full rounded-xl border border-gray-200 bg-gray-50 px-4 text-sm font-medium text-gray-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                    {{ $trip->estimasi_anggaran !== null ? number_format($trip->estimasi_anggaran, 2, '.', ',') : '-' }}
                </div>
            </div>
        </div>
    </x-card-table>

    <x-card-table class="mt-6">
        <form action="{{ route('daily_activity.store') }}" method="POST">
            @csrf
            <input type="hidden" name="trip_id" value="{{ $trip->id }}">
            @if ($errors->any())
                <div
                    class="mb-4 rounded-xl bg-error-50 px-4 py-3 text-sm text-error-500 dark:bg-error-500/15 dark:text-error-500">
                    <ul class="list-disc space-y-1 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <h3 class="text-base font-bold text-gray-900 dark:text-white">Tambah Aktivitas Harian</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="table-stack w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="whitespace-nowrap bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                        <tr>
                            <th class="px-4 py-3 w-8">No</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Jam</th>
                            <th class="px-4 py-3">Nama Aktivitas</th>
                            <th class="px-4 py-3">Prioritas</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Catatan</th>
                            <th class="px-4 py-3 text-right">Biaya</th>
                            <th class="px-4 py-3 w-10"></th>
                        </tr>
                    </thead>
                    <tbody id="activity-rows" class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach ($activities as $activity)
                            <tr class="activity-row">
                                <td class="px-4 py-2 text-center text-xs text-gray-400" data-label="No">
                                    <span class="row-num">{{ $loop->iteration }}</span>
                                    <input type="hidden" name="id[]" value="{{ $activity->id }}">
                                </td>
                                <td class="px-4 py-2" data-label="Tanggal">
                                    <input type="date" name="tanggal[]"
                                        value="{{ $activity->tanggal ?? $trip->tanggal_mulai->format('Y-m-d') }}"
                                        min="{{ $trip->tanggal_mulai->format('Y-m-d') }}"
                                        max="{{ $trip->tanggal_akhir->format('Y-m-d') }}"
                                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-brand-500 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                </td>
                                <td class="px-4 py-2" data-label="Jam">
                                    <input type="time" name="waktu[]"
                                        value="{{ \Carbon\Carbon::parse($activity->waktu)->format('H:i') }}"
                                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-brand-500 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                </td>
                                <td class="px-4 py-2" data-label="Nama Aktivitas">
                                    <input type="text" name="nama_aktivitas[]"
                                        value="{{ $activity->nama_aktivitas }}"
                                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-brand-500 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                </td>
                                <td class="px-4 py-2" data-label="Prioritas">
                                    <select name="prioritas[]"
                                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-brand-500 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                        <option value="">— Pilih —</option>
                                        @foreach ($prioritas as $p)
                                            <option value="{{ $p }}" @selected($p === $activity->prioritas)>
                                                {{ $p }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-4 py-2" data-label="Status">
                                    <select name="status[]"
                                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-brand-500 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                        @foreach ($status as $s)
                                            <option value="{{ $s }}" @selected($s === $activity->status)>
                                                {{ $s }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-4 py-2" data-label="Catatan">
                                    <input type="text" name="catatan[]" value="{{ $activity->catatan }}"
                                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-brand-500 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                </td>
                                <td class="px-4 py-2 text-right text-sm font-medium text-gray-900 dark:text-white"
                                    data-label="Biaya">
                                    {{ $activity->biaya !== null ? 'Rp ' . number_format($activity->biaya, 0, ',', '.') : '-' }}
                                </td>
                                <td class="px-4 py-2 text-center"></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @php
                $today = now()->toDateString();
                $mulai = $trip->tanggal_mulai->format('Y-m-d');
                $akhir = $trip->tanggal_akhir->format('Y-m-d');
                $defaultTanggal = $today < $mulai ? $mulai : ($today > $akhir ? $akhir : $today);
            @endphp

            <template id="activity-template">
                <table>
                    <tbody>
                        <tr class="activity-row">
                            <td class="px-4 py-2 text-center text-xs text-gray-400" data-label="No">
                                <span class="row-num"></span>
                                <input type="hidden" name="id[]" value="">
                            </td>
                            <td class="px-4 py-2" data-label="Tanggal">
                                <input type="date" name="tanggal[]" value="{{ $defaultTanggal }}"
                                    min="{{ $mulai }}" max="{{ $akhir }}"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-brand-500 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            </td>
                            <td class="px-4 py-2" data-label="Jam">
                                <input type="time" name="waktu[]" value="{{ now()->format('H:i') }}"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-brand-500 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            </td>
                            <td class="px-4 py-2" data-label="Nama Aktivitas">
                                <input type="text" name="nama_aktivitas[]" placeholder="Nama aktivitas..."
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-brand-500 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            </td>
                            <td class="px-4 py-2" data-label="Prioritas">
                                <select name="prioritas[]"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-brand-500 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                    <option value="">— Pilih —</option>
                                    @foreach ($prioritas as $p)
                                        <option value="{{ $p }}">{{ $p }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-4 py-2" data-label="Status">
                                <select name="status[]" data-default="{{ $trip->status?->value }}"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-brand-500 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                                    @foreach ($status as $s)
                                        <option value="{{ $s }}"
                                            {{ $s == $trip->status?->value ? 'selected' : '' }}>{{ $s }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-4 py-2" data-label="Catatan">
                                <input type="text" name="catatan[]" placeholder="Catatan..."
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-brand-500 focus:outline-none dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                            </td>
                            <td class="px-4 py-2 text-right text-sm text-gray-400 dark:text-gray-500" data-label="Biaya">-
                            </td>
                            <td class="px-4 py-2 text-center">
                                <button type="button" class="btn-hapus-baris hidden text-error-500 hover:text-error-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </template>

            <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <button type="button" id="btn-tambah-baris"
                    class="flex w-full items-center justify-center gap-1 rounded-lg border border-brand-500 px-3 py-2.5 text-sm font-medium text-brand-500 hover:bg-brand-50 sm:w-auto dark:hover:bg-slate-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Baris
                </button>
                <button type="submit"
                    class="w-full rounded-xl bg-brand-500 px-6 py-2.5 text-center text-sm font-semibold text-white hover:bg-brand-600 sm:w-auto">
                    Simpan Aktivitas
                </button>
            </div>
        </form>
        @vite('resources/js/aktivitas.js')
    </x-card-table>
</x-layouts::tailadmin>
