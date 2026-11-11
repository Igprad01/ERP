<?php

namespace App\Http\Controllers;

use App\Http\Requests\aktivitasRequest;
use App\Models\activities;
use App\Enums\Enums\Prioritas;
use App\Enums\Enums\Status;

class ActivitiesController extends Controller
{
    public function create(string $trip_id)
    {
        $trip       = activities::DetailView($trip_id);
        $activities = $trip->activities;
        $prioritas  = Prioritas::prioritas();
        $status     = Status::status();

        return view('Transaksi.Daily_activity.tambah', compact('trip', 'activities', 'prioritas', 'status'));
    }

    public function store(aktivitasRequest $request)
    {
        activities::Add($request->validated());

        return redirect()
            ->route('trip', $request->trip_id)
            ->with('success', 'berhasil ditambahkan');
    }
}
