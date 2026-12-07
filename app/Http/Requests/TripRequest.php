<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TripRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('status') || blank($this->status)) {
            $this->merge([
                'status' => 'Belum Dijalankan',
            ]);
        }

        if ($this->has('estimasi_anggaran') && is_string($this->estimasi_anggaran)) {
            $cleaned = str_replace([',', '.'], '', $this->estimasi_anggaran);
            $this->merge([
                'estimasi_anggaran' => $cleaned !== '' ? $cleaned : null,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
            'aktivitas' => 'required|string|max:255',
            'lokasi' => 'nullable|string|max:255',
            'category_id' => [
                'required',
                Rule::exists('table_category', 'id')
                    ->where(fn ($query) => $query->where('tipe', 'trip')->orWhereNull('tipe')),
            ],
            'orang' => 'nullable|string|max:255',
            'estimasi_anggaran' => 'nullable|numeric|min:0',
            'catatan' => 'nullable|string',
            'status' => 'required|string|in:Done,Pending,Batal,Belum Dijalankan,Masih dijalankan',
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi',
            'tanggal_akhir.required' => 'Tanggal akhir wajib diisi',
            'tanggal_akhir.after_or_equal' => 'Tanggal akhir harus setelah tanggal mulai',
            'aktivitas.required' => 'Aktivitas wajib diisi',
            'category_id.required' => 'Kategori wajib diisi',
            'category_id.exists' => 'Kategori tidak valid',
            'status.required' => 'Status wajib diisi',
            'status.in' => 'Status tidak valid',
        ];
    }
}
