<?php

namespace App\Http\Controllers;

use App\Enums\Enums\Prioritas;
use App\Enums\Enums\Status;
use App\Http\Requests\aktivitasRequest;
use App\Models\Activity;
use Illuminate\Http\Request;

class ActivitiesController extends Controller
{
    public function create(Request $request, string $trip_id)
    {
        $trip = Activity::detailView($trip_id, $request->user()->id);
        $activities = $trip->activities()
            ->withSum(Activity::biayaSum(), 'nominal')
            ->get();
        $prioritas = Prioritas::prioritas();
        $status = Status::status();

        return view('Transaksi.Daily_activity.tambah', compact('trip', 'activities', 'prioritas', 'status'));
    }

    public function store(aktivitasRequest $request)
    {
        Activity::add($request->validated());

        return redirect()
            ->route('daily_activity.create', $request->validated()['trip_id'])
            ->with('success', 'Aktivitas berhasil disimpan');
    }
}
