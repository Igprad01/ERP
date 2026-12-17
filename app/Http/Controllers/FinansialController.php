<?php

namespace App\Http\Controllers;

use App\Enums\Enums\Status;
use App\Enums\Enums\TransaksiType;
use App\Http\Requests\FinansialRequest;
use App\Models\Category;
use App\Models\Finansial;
use App\Models\Trip;
use Illuminate\Http\Request;

class FinansialController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $filter = $request->only(['transaksi_type', 'bulan', 'tahun', 'trip_id']);
        $finansials = Finansial::view($filter, $user->id);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diambil',
                'data' => $finansials,
            ]);
        }

        return view('Transaksi.Keuangan.index', [
            'finansials' => $finansials,
            'trips' => Trip::options($user->id),
            'summary' => Finansial::summary($filter, $user->id),
            'user' => $user,
        ]);
    }

    public function create(Request $request)
    {
        if ($request->user()->saldo_awal === null) {
            return redirect()->route('finansial')
                ->with('open_saldo_modal', true)
                ->with('warning', 'Isi saldo awal sebelum mencatat transaksi.');
        }

        if (Category::doesntExist()) {
            return redirect()->route('category.create')
                ->with('warning', 'Tambahkan kategori sebelum mencatat transaksi.');
        }

        return view('Transaksi.Keuangan.tambah', Finansial::formData($request->user()->id));
    }

    public function store(FinansialRequest $request)
    {
        if ($request->user()->saldo_awal === null) {
            return redirect()->route('finansial')
                ->with('open_saldo_modal', true)
                ->with('warning', 'Isi saldo awal sebelum mencatat transaksi.');
        }

        $finansial = Finansial::add($request->validated(), $request->user()->id);

        if ($finansial->transaksi_type === TransaksiType::EXPENSE && $finansial->trip_id) {
            return redirect()->route('finansial.detail', $finansial->id)
                ->with('success', 'Transaksi berhasil ditambahkan. Atur rincian aktivitas di bawah.');
        }

        return redirect()->route('finansial')
            ->with('success', 'Transaksi berhasil ditambahkan');
    }

    public function edit(Request $request, $id)
    {
        $finansial = $request->user()->finansials()->findOrFail($id);

        return view('Transaksi.Keuangan.edit', array_merge(Finansial::formData($request->user()->id, $finansial->id), [
            'finansial' => $finansial,
        ]));
    }

    public function update(FinansialRequest $request, $id)
    {
        Finansial::edit($request->validated(), $id, $request->user()->id);

        return redirect()->route('finansial')
            ->with('success', 'Transaksi berhasil diupdate');
    }

    public function detail(Request $request, $id)
    {
        $finansial = $request->user()->finansials()->with('trip')->findOrFail($id);

        abort_unless($finansial->transaksi_type?->value === 'expense', 404);

        $trips = $finansial->trip_id
            ? collect()
            : Trip::availableForFinansial($request->user()->id, $finansial->id);
        $trip = $finansial->trip ?? $trips->firstWhere('id', (int) $request->query('trip_id'));

        $activities = $trip ? $trip->activities()->with('trip')->get() : collect();
        $alokasi = $finansial->activityCosts()->pluck('nominal', 'activity_id');
        $statusBisaDiinput = Finansial::statusBisaDiinput();

        $nominalAwal = $activities->mapWithKeys(function ($a) use ($alokasi, $statusBisaDiinput) {
            if (! in_array($a->status, $statusBisaDiinput, true)) {
                return [(string) $a->id => '0'];
            }

            $value = old('nominal.' . $a->id, $alokasi[$a->id] ?? null);
            $num = $value !== null ? (float) str_replace(',', '', (string) $value) : 0;

            return [(string) $a->id => number_format($num, 0, '', ',')];
        });

        $estimasiTrip = $trip?->estimasi_anggaran !== null ? (float) $trip->estimasi_anggaran : null;
        $realisasiLain = $trip
            ? (float) $trip->finansials()
                ->where('transaksi_type', TransaksiType::EXPENSE->value)
                ->where('status', Status::Done->value)
                ->where('id', '!=', $finansial->id)
                ->sum('total_cost')
            : 0.0;

        return view('Transaksi.Keuangan.detail', compact('finansial', 'trips', 'trip', 'activities', 'alokasi', 'estimasiTrip', 'realisasiLain', 'statusBisaDiinput', 'nominalAwal'));
    }

    public function saveBreakdown(FinansialRequest $request, $id)
    {
        $finansial = $request->user()->finansials()->findOrFail($id);

        abort_unless($finansial->transaksi_type?->value === 'expense', 404);

        $validated = $request->validated();
        $tripId = $finansial->trip_id ?: ($validated['trip_id'] ?? null);

        if (! $finansial->trip_id && $tripId) {
            $finansial->update(['trip_id' => $tripId]);
        }

        Finansial::saveBreakdown($finansial, $validated['nominal'] ?? []);

        return redirect()->route('finansial.detail', $finansial->id)
            ->with('success', 'Rincian aktivitas berhasil disimpan');
    }

    public function destroy(Request $request, $id)
    {
        Finansial::remove($id, $request->user()->id);

        return redirect()->route('finansial')
            ->with('success', 'Transaksi berhasil dihapus');
    }

    public function saldoStore(FinansialRequest $request)
    {
        $edit = Finansial::saldo((float) $request->validated()['saldo_awal'], $request->user()->id);

        return redirect()->route('finansial')
            ->with('success', $edit ? 'Saldo awal berhasil diupdate' : 'Saldo awal berhasil ditambahkan');
    }
}
