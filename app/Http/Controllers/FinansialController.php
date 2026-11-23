<?php

namespace App\Http\Controllers;

use App\Enums\Enums\TransaksiType;
use App\Http\Requests\FinansialRequest;
use App\Models\Category;
use App\Models\Finansial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Validation\ValidationException;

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
            return redirect()->route('finansial')
                ->with('open_saldo_modal', true)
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

    public function saldoStore(FinansialRequest $request)
    {
        $data = $request->validated();

        $user_id = $request->user()->id;
        $isEdit = DB::transaction(function () use ($data, $user_id) {
            $user = User::whereKey($user_id)->lockForUpdate()->firstOrFail();
            $isEdit = $user->saldo_awal !== null;
            $balance = (float) Finansial::summary([], $user->id)['balance'];
            $awalSaldo = (float) $data['saldo_awal'];
            $saldo = $awalSaldo + $balance;

            if($saldo < 0 ) {
                throw ValidationException::withMessages([
                    'saldo_awal' => 'Saldo awal tidak mencukupi',
                ]);
            }

            $user->update([
                'saldo_awal' => $awalSaldo,
                'saldo' => $saldo,
            ]);
            return $isEdit;
        });

        return redirect()->route('finansial')
            ->with('success', $isEdit ? 'Saldo awal berhasil diperbarui' : 'Saldo awal berhasil disimpan');
    }

    private function transaksiTypes(): array
    {
        return [TransaksiType::INCOME, TransaksiType::EXPENSE];
    }
}
