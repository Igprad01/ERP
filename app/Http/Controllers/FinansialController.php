<?php

namespace App\Http\Controllers;

use App\Enums\Enums\TransaksiType;
use App\Http\Requests\FinansialRequest;
use App\Models\Category;
use App\Models\Finansial;
use Illuminate\Http\Request;

class FinansialController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $filter = $request->only(['transaksi_type', 'bulan', 'tahun']);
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
            'summary' => Finansial::summary($filter, $user->id),
            'user' => $user,
        ]);
    }

    public function create(Request $request)
    {
        if ($request->user()->saldo_awal === null) {
            return redirect()->route('finansial.saldo')
                ->with('warning', 'Isi saldo awal sebelum mencatat transaksi.');
        }

        if (Category::doesntExist()) {
            return redirect()->route('category.create')
                ->with('warning', 'Tambahkan kategori sebelum mencatat transaksi.');
        }

        return view('Transaksi.Keuangan.tambah', array_merge(Finansial::formData(), [
            'transaksiTypes' => $this->transaksiTypes(),
        ]));
    }

    public function store(FinansialRequest $request)
    {
        if ($request->user()->saldo_awal === null) {
            return redirect()->route('finansial.saldo')
                ->with('warning', 'Isi saldo awal sebelum mencatat transaksi.');
        }

        Finansial::add($request->validated(), $request->user()->id);

        return redirect()->route('finansial')
            ->with('success', 'Transaksi berhasil ditambahkan');
    }

    public function edit(Request $request, $id)
    {
        return view('Transaksi.Keuangan.edit', array_merge(Finansial::formData(), [
            'finansial' => $request->user()->finansials()->findOrFail($id),
            'transaksiTypes' => $this->transaksiTypes(),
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

    public function saldoForm(Request $request)
    {
        if ($request->user()->saldo_awal !== null) {
            return redirect()->route('finansial')
                ->with('warning', 'Saldo awal sudah diatur.');
        }

        return redirect()->route('finansial')->with('open_saldo_modal', true);
    }

    public function saldoStore(Request $request)
    {
        $user = $request->user();

        if ($user->saldo_awal !== null) {
            return redirect()->route('finansial')
                ->with('warning', 'Saldo awal sudah diatur.');
        }

        $request->merge([
            'saldo_awal' => str_replace(',', '', (string) $request->input('saldo_awal')),
        ]);

        $data = $request->validate([
            'saldo_awal' => ['required', 'numeric'],
        ], [
            'saldo_awal.required' => 'Saldo awal wajib diisi',
            'saldo_awal.numeric' => 'Saldo awal harus berupa angka',
        ]);

        $user->update([
            'saldo_awal' => $data['saldo_awal'],
            'saldo' => $data['saldo_awal'],
        ]);

        return redirect()->route('finansial')
            ->with('success', 'Saldo awal berhasil disimpan');
    }

    private function transaksiTypes(): array
    {
        return [TransaksiType::INCOME, TransaksiType::EXPENSE];
    }
}
