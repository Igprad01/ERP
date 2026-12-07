<?php

namespace App\Http\Controllers;

use App\Http\Requests\aktivitasRequest;
use App\Models\activities;
use App\Enums\Enums\Prioritas;
use App\Enums\Enums\Status;
use Illuminate\Http\Request;

class ActivitiesController extends Controller
{
    public function create(Request $request, string $trip_id)
    {
        $trip       = activities::DetailView($trip_id, $request->user()->id);
        $activities = $trip->activities()->withSum([
            'activityCosts as biaya' => fn ($q) => $q
                ->whereHas('finansial', fn ($f) => $f->where('status', Status::Done->value)),
        ], 'nominal')->get();
        $prioritas  = Prioritas::prioritas();
        $status     = Status::status();

        return view('Transaksi.Daily_activity.tambah', compact('trip', 'activities', 'prioritas', 'status'));
    }

    public function store(aktivitasRequest $request)
    {
        activities::Add($request->validated());

        return redirect()
            ->route('trip')
            ->with('success', 'berhasil ditambahkan');
    }
}
