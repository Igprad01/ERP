<?php

namespace App\Http\Controllers;

use App\Models\Finansial;
use App\Models\Trip;
use Illuminate\Http\Request;

class LaporanKeuanganController extends Controller
{
    public function index(Request $request)
    {
        $filter = $this->filter($request);
        $userId = $request->user()->id;

        return view('Laporan.Keuangan.index', [
            'finansials' => Finansial::view($filter, $userId),
            'summary' => Finansial::summary($filter, $userId),
            'trips' => Trip::options($userId),
        ]);
    }

    public function export(Request $request)
    {
        $rows = Finansial::exportRows($this->filter($request), $request->user()->id)
            ->map(fn ($item) => [
                $item->transaksi_date?->format('Y-m-d'),
                $item->reference_number,
                $item->transaksi_type?->value,
                $item->category?->nama,
                $item->trip?->label() ?? '-',
                $item->trip_id ? '-' : $item->status?->value,
                (float) $item->total_cost,
                $item->catatan,
            ]);

        return $this->streamCsv($this->filename('laporan-keuangan'), [
            'Tanggal', 'Ref', 'Tipe', 'Kategori', 'Trip', 'Status', 'Nominal', 'Catatan',
        ], $rows);
    }

    private function filter(Request $request): array
    {
        return $request->only(['transaksi_type', 'bulan', 'tahun', 'trip_id']);
    }
}
