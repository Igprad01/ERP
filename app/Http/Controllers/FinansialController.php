<?php

namespace App\Http\Controllers;

use App\Http\Requests\FinansialRequest;
use App\Models\Category;
use App\Models\Finansial;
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
            'trips' => Finansial::tripOptions($user->id),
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

        Finansial::add($request->validated(), $request->user()->id);

        return redirect()->route('finansial')
            ->with('success', 'Transaksi berhasil ditambahkan');
    }

    public function edit(Request $request, $id)
    {
        return view('Transaksi.Keuangan.edit', array_merge(Finansial::formData($request->user()->id), [
            'finansial' => $request->user()->finansials()->findOrFail($id),
        ]));
    }

    public function update(FinansialRequest $request, $id)
    {
        Finansial::edit($request->validated(), $id, $request->user()->id);

        return redirect()->route('finansial')
            ->with('success', 'Transaksi berhasil diupdate');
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
