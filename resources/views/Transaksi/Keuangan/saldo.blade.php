<dialog x-ref="saldoDialog" aria-labelledby="saldo-modal-title" x-init="if ({{ $errors->has('saldo_awal') || session('open_saldo_modal') ? 'true' : 'false' }}) $nextTick(() => $el.showModal())" @click.self="$el.close()"
    class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-gray-200 bg-white p-0 text-left shadow-xl backdrop:bg-gray-900/50 dark:border-gray-800 dark:bg-gray-900">
    @php
        $isEdit = $user->saldo_awal !== null;
    @endphp

    <form action="{{ route('finansial.saldo.store') }}" method="POST" class="space-y-5 p-6" data-no-confirm>
        @csrf

        <div>
            <h2 id="saldo-modal-title" class="text-xl font-bold text-gray-800 dark:text-white">
                {{ $isEdit ? 'Edit Saldo Awal' : 'Atur Saldo Awal' }}</h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Saldo awal bisa diubah kapan saja. Saldo saat ini
                dihitung ulang dari saldo awal ditambah transaksi berstatus Done.</p>
        </div>

        <div>
            <label for="saldo_awal" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">Saldo
                Awal (Rp)</label>
            <input type="text" name="saldo_awal" id="saldo_awal"
                value="{{ old('saldo_awal', $isEdit ? number_format((float) $user->saldo_awal, 0, '', '.') : '') }}"
                inputmode="numeric" placeholder="0" autofocus
                class="mt-1 block w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none transition focus:border-brand-500 focus:ring-1 focus:ring-brand-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
                required>
            @error('saldo_awal')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-4 sm:flex-row sm:justify-end dark:border-gray-800">
            <button type="button" @click="$refs.saldoDialog.close()"
                class="w-full px-4 py-2 text-center text-sm font-medium text-gray-600 transition hover:text-gray-900 sm:w-auto dark:text-gray-400 dark:hover:text-white">
                Batal
            </button>
            <button type="submit"
                class="w-full cursor-pointer rounded-lg bg-brand-500 px-5 py-2.5 text-center text-sm font-medium text-white shadow-sm transition hover:bg-brand-600 sm:w-auto">
                {{ $isEdit ? 'Update' : 'Simpan' }}
            </button>
        </div>
    </form>
    @vite('resources/js/saldo.js')
</dialog>
