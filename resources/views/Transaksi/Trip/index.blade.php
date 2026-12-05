<x-layouts::tailadmin title="Trip">
    <x-card-table>
        <div class="mb-4 flex items-center justify-between">
            <h1 class="text-xl font-bold text-gray-800 dark:text-white">Trip List</h1>
            <a href="{{ route('Trip.tambah') }}"
                class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white hover:bg-brand-600">
                Tambah
            </a>
        </div>


        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <tr>
                        <th scope="col" class="px-6 py-3">No</th>
                        <th scope="col" class="px-6 py-3">Tanggal Mulai</th>
                        <th scope="col" class="px-6 py-3">Tanggal Berakhir</th>
                        <th scope="col" class="px-6 py-3"> Aktivitas</th>
                        <th scope="col" class="px-6 py-3">Lokasi</th>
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
                            <td class="px-6 py-3 text-right">
                                {{ $item->estimasi_anggaran !== null ? 'Rp ' . number_format($item->estimasi_anggaran, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-6 py-3 text-right">
                                <a href="{{ route('finansial', ['trip_id' => $item->id]) }}"
                                    class="text-brand-500 hover:underline">
                                    Rp {{ number_format($item->realisasi, 0, ',', '.') }}
                                </a>
                            </td>
                            <td @class([
                                'px-6 py-3 text-right font-medium',
                                'text-gray-400' => $item->SisaEstimasi() === null,
                                'text-red-600 dark:text-red-400' =>
                                    $item->SisaEstimasi() !== null && $item->SisaEstimasi() < 0,
                                'text-green-600 dark:text-green-400' =>
                                    $item->SisaEstimasi() !== null && $item->SisaEstimasi() >= 0,
                            ])>
                                {{ $item->sisaestimasi() !== null ? 'Rp ' . number_format($item->sisaestimasi(), 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-6 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('daily_activity.create', $item->id) }}"
                                        class="text-blue-500 hover:text-blue-600 p-1"><x-heroicon-o-document-text
                                            class="h-4 w-4" /></a>
                                    <a href="{{ route('trip.edit', $item->id) }}"
                                        class="text-amber-500 hover:text-amber-600 p-1">
                                        <x-heroicon-o-pencil-square class="h-4 w-4" /></a>
                                    <form action="{{ route('trip.destroy', $item->id) }}" method="POST"
                                        class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="cursor-pointer text-red-500 hover:text-red-600 p-1" title="Delete">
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
