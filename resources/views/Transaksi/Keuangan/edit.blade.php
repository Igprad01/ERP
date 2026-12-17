<x-layouts::tailadmin title="Edit Transaksi">
    <x-card-table>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-xl font-bold text-gray-800 dark:text-white">Edit Transaksi</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $finansial->reference_number }}</p>
        </div>

        <form action="{{ route('finansial.update', $finansial->id) }}" method="POST"
            x-data="{ type: '{{ old('transaksi_type', $finansial->transaksi_type?->value ?? 'expense') }}', tripId: '{{ old('trip_id', $finansial->trip_id) }}' }">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-x-8 gap-y-5 lg:grid-cols-2">
                <div class="space-y-5">
                    <h2
                        class="border-b border-gray-200 pb-2 text-sm font-semibold uppercase text-gray-500 dark:border-gray-700 dark:text-gray-400">
                        Info Transaksi
                    </h2>

                    <div>
                        <label for="transaksi_date"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Tanggal
                            Transaksi</label>
                        <input type="date" name="transaksi_date" id="transaksi_date"
                            value="{{ old('transaksi_date', $finansial->transaksi_date?->format('Y-m-d')) }}"
                            class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                        @error('transaksi_date')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="transaksi_type"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Tipe
                            Transaksi</label>
                        <select name="transaksi_type" id="transaksi_type" x-model="type"
                            class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                            required>
                            @foreach ($transaksiTypes as $transaksiType)
                                <option value="{{ $transaksiType->value }}"
                                    {{ old('transaksi_type', $finansial->transaksi_type?->value) === $transaksiType->value ? 'selected' : '' }}>
                                    {{ $transaksiType->label() }}</option>
                            @endforeach
                        </select>
                        @error('transaksi_type')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div x-show="!(type === 'expense' && tripId)" x-cloak>
                        <label for="status"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                        <select name="status" id="status" x-ref="status"
                            class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                            required>
                            @foreach ($statuss as $status)
                                <option value="{{ $status }}"
                                    {{ old('status', $finansial->status?->value) === $status ? 'selected' : '' }}>
                                    {{ $status }}</option>
                            @endforeach
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="catatan"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Catatan</label>
                        <textarea name="catatan" id="catatan" rows="4" placeholder="Keterangan transaksi (opsional)"
                            class="mt-1 block w-full resize-none rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">{{ old('catatan', $finansial->catatan) }}</textarea>
                        @error('catatan')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="space-y-5">
                    <h2
                        class="border-b border-gray-200 pb-2 text-sm font-semibold uppercase text-gray-500 dark:border-gray-700 dark:text-gray-400">
                        Kategori & Nominal
                    </h2>

                    <div x-show="type === 'income'" x-cloak>
                        <label for="category_id_income"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Kategori
                            Pemasukan</label>
                        <select name="category_id" id="category_id_income" x-bind:required="type === 'income'"
                            x-bind:disabled="type !== 'income'"
                            class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                            <option value="">Pilih Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $finansial->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div x-show="type === 'expense'" x-cloak>
                        <label for="category_id_expense"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Kategori
                            Pengeluaran</label>
                        <select name="category_id" id="category_id_expense" x-ref="category"
                            x-bind:required="type === 'expense'" x-bind:disabled="type !== 'expense'"
                            class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                            <option value="">Pilih Kategori</option>
                            @foreach ($categories->merge($tripCategories)->unique('id') as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $finansial->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    @error('category_id')
                        <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror

                    <div x-show="type === 'expense'" x-cloak>
                        <label for="trip_id"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Trip
                            (opsional)</label>
                        <select name="trip_id" id="trip_id" x-model="tripId" x-bind:disabled="type !== 'expense'"
                            x-on:change="const opt = $event.target.selectedOptions[0]; $refs.total_cost.value = opt.dataset.estimasi ?? ''; $refs.total_cost.dispatchEvent(new Event('input')); $refs.category.value = opt.dataset.category ?? ''"
                            class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white">
                            <option value="">Tanpa trip</option>
                            @foreach ($trips as $trip)
                                <option value="{{ $trip->id }}"
                                    data-estimasi="{{ $trip->estimasi_anggaran !== null ? (float) $trip->estimasi_anggaran : '' }}"
                                    data-category="{{ $trip->category_id ?? '' }}"
                                    {{ old('trip_id', $finansial->trip_id) == $trip->id ? 'selected' : '' }}>
                                    #{{ $trip->id }} — {{ $trip->lokasi ?? '-' }}
                                    ({{ $trip->tanggal_mulai?->format('d M Y') ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                        @error('trip_id')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="total_cost"
                            class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Nominal
                            (Rp)</label>
                        <input type="text" inputmode="numeric" name="total_cost" id="total_cost" x-ref="total_cost"
                            @if ($finansial->activityCosts()->exists()) readonly @endif
                            value="{{ old('total_cost') ? number_format((float) str_replace(',', '', old('total_cost')), 0, '', ',') : number_format((float) $finansial->total_cost, 0, '', ',') }}"
                            oninput="this.value = this.value.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, ',')"
                            placeholder="0"
                            class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition read-only:bg-gray-100 focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white dark:read-only:bg-gray-800"
                            required>
                        <p class="mt-1 text-xs text-gray-400 dark:text-gray-500">
                            @if ($finansial->activityCosts()->exists())
                                Nominal mengikuti total rincian aktivitas. Ubah lewat halaman detail keuangan.
                            @else
                                Terisi otomatis dari estimasi trip. Setelah rincian aktivitas disimpan, nominal ini
                                menjadi total pengeluaran.
                            @endif
                        </p>
                        @error('total_cost')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div
                class="mt-8 flex flex-col-reverse gap-3 border-t border-gray-200 pt-4 sm:flex-row sm:justify-end dark:border-gray-800">
                <a href="{{ route('finansial') }}"
                    class="w-full px-4 py-2 text-center text-sm font-medium text-gray-600 transition hover:text-gray-900 sm:w-auto dark:text-gray-400 dark:hover:text-white">
                    Batal
                </a>
                <button type="submit"
                    class="w-full cursor-pointer rounded-lg bg-brand-500 px-5 py-2.5 text-center text-sm font-medium text-white shadow-sm transition hover:bg-brand-600 sm:w-auto">
                    Update
                </button>
            </div>
        </form>
    </x-card-table>
</x-layouts::tailadmin>
