<?php

namespace App\Http\Controllers;

use App\Http\Requests\TripRequest;
use App\Models\Category;
use App\Models\Trip;
use Illuminate\Http\Request;

class TripController extends Controller
{
    public function index(Request $request)
    {
        $trip = Trip::view($request->user()->id);
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diambil',
                'data' => $trip,
            ]);
        }

        return view('Transaksi.Trip.index', compact('trip'));
    }

    public function create()
    {
        $categories = Category::tipe('trip')->get();

        return view('Transaksi.Trip.tambah', compact('categories'));
    }

    public function store(TripRequest $request)
    {
        Trip::add($request->validated(), $request->user()->id);

        return redirect()->route('trip')->with('success', 'Trip berhasil ditambahkan');
    }

    public function edit(Request $request, $id)
    {
        $trip = $request->user()->trips()->findOrFail($id);
        $categories = Category::tipe('trip')->get();

        return view('Transaksi.Trip.edit', compact('trip', 'categories'));
    }

    public function update(TripRequest $request, $id)
    {
        $trip = $request->user()->trips()->findOrFail($id);
        $trip->update($request->validated());

        return redirect()->route('trip')->with('success', 'Trip berhasil diupdate');
    }

    public function destroy(Request $request, $id)
    {
        $request->user()->trips()->findOrFail($id)->delete();

        return redirect()->route('trip')->with('success', 'Trip berhasil dihapus');
    }
}
