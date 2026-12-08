<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LaporanAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $filter = $this->filter($request);
        $userId = $request->user()->id;

        return view('Laporan.Aktivitas.index', [
            'activities' => Activity::laporan($filter, $userId),
            'rekap' => Activity::rekapLaporan($filter, $userId),
            'trips' => Trip::options($userId),
        ]);
    }

    public function export(Request $request)
    {
        $rows = Activity::exportRows($this->filter($request), $request->user()->id)
            ->map(fn (Activity $activity) => [
                $activity->tanggal ? Carbon::parse($activity->tanggal)->format('Y-m-d') : '',
                $activity->waktu,
                $activity->nama_aktivitas,
                $activity->trip?->label() ?? '-',
                $activity->prioritas,
                $activity->status,
                (float) ($activity->biaya ?? 0),
                $activity->catatan,
            ]);

        return $this->streamCsv($this->filename('laporan-aktivitas'), [
            'Tanggal', 'Jam', 'Aktivitas', 'Trip', 'Prioritas', 'Status', 'Biaya', 'Catatan',
        ], $rows);
    }

    private function filter(Request $request): array
    {
        return $request->only(['bulan', 'tahun', 'trip_id']);
    }
}
