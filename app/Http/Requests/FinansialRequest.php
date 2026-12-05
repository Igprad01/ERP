<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FinansialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->routeIs('finansial.saldo.store')) {
            $this->merge([
                'saldo_awal' => str_replace(['.', ','], '', (string) $this->input('saldo_awal')),
            ]);

            return;
        }

        if ($this->input('transaksi_type') === 'income') {
            $this->merge(['trip_id' => null]);
        }
    }

    public function rules(): array
    {
        if ($this->routeIs('finansial.saldo.store')) {
            return ['saldo_awal' => 'required|numeric|min:0'];
        }

        return [
            'transaksi_date' => 'nullable|date',
            'transaksi_type' => 'required|in:income,expense',
            'trip_id' => [
                'nullable',
                Rule::exists('table_trip', 'id')->where('user_id', $this->user()->id),
            ],
            'category_id' => [
                'required',
                Rule::exists('table_category', 'id')
            ],
            'total_cost' => 'required|numeric|gt:0',
            'status' => 'required|in:Done,Pending,Batal,Belum Dijalankan',
            'catatan' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        if ($this->routeIs('finansial.saldo.store')) {
            return [
                'saldo_awal.required' => 'Saldo awal wajib diisi',
                'saldo_awal.numeric' => 'Saldo awal harus berupa angka',
                'saldo_awal.min' => 'Saldo awal tidak boleh negatif',
            ];
        }

        return [
            'transaksi_date.date' => 'Format tanggal tidak valid',
            'transaksi_type.required' => 'Tipe transaksi wajib dipilih',
            'transaksi_type.in' => 'Tipe transaksi tidak valid',
            'trip_id.exists' => 'Trip tidak valid',
            'total_cost.required' => 'Nominal wajib diisi',
            'total_cost.numeric' => 'Nominal harus berupa angka',
            'total_cost.gt' => 'Nominal harus lebih dari 0',
            'status.required' => 'Status wajib dipilih',
            'status.in' => 'Status tidak valid',
        ];
    }
}
