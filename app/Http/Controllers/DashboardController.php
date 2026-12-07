<?php

namespace App\Http\Controllers;

use App\Models\Finansial;
use App\Models\Trip;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $bulan = (int) now()->month;
        $tahun = (int) now()->year;

        return view('dashboard.index', [
            'user' => $user,
            'summary' => Finansial::summary(['bulan' => $bulan, 'tahun' => $tahun], $user->id),
            'kategori' => Finansial::expenseByCategory($bulan, $tahun, $user->id),
            'trips' => Trip::terdekat($user->id),
            'terakhir' => Finansial::terakhir($user->id),
        ]);
    }
}
