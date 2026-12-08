<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LaporanTripController extends Controller
{
    public function index(Request $request)
    {
        $filter = $this->filter($request);
        $userId = $request->user()->id;

        return view('Laporan.Trip.index', [
            'trips' => Trip::laporan($filter, $userId),
            'rekap' => Trip::rekapLaporan($filter, $userId),
        ]);
    }

    public function export(Request $request)
    {
        $rows = Trip::exportRows($this->filter($request), $request->user()->id)
            ->flatMap(fn (Trip $trip) => $this->tripRows($trip));

        return $this->streamCsv($this->filename('laporan-trip'), [
            'Trip', 'Lokasi', 'Tgl Mulai', 'Tgl Akhir', 'Status Trip', 'Estimasi', 'Realisasi', 'Sisa',
            'Tgl Aktivitas', 'Jam', 'Aktivitas', 'Prioritas', 'Status Aktivitas', 'Biaya', 'Catatan',
        ], $rows);
    }

    private function filter(Request $request): array
    {
        return $request->only(['bulan', 'tahun']);
    }

    private function tripRows(Trip $trip): array
    {
        $tripRow = [
            $trip->id,
            $trip->lokasi,
            $trip->tanggal_mulai?->format('Y-m-d'),
            $trip->tanggal_akhir?->format('Y-m-d'),
            $trip->status?->value,
            (float) $trip->estimasi_anggaran,
            $trip->RealisasiTrip(),
            $trip->SisaEstimasi() ?? '',
        ];

        if ($trip->activities->isEmpty()) {
            return [array_merge($tripRow, array_fill(0, 7, ''))];
        }

        return $trip->activities
            ->map(fn (Activity $activity) => array_merge($tripRow, [
                $activity->tanggal ? Carbon::parse($activity->tanggal)->format('Y-m-d') : '',
                $activity->waktu,
                $activity->nama_aktivitas,
                $activity->prioritas,
                $activity->status,
                (float) ($activity->biaya ?? 0),
                $activity->catatan,
            ]))
            ->all();
    }
}
