<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class aktivitasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'trip_id'          => 'required|exists:table_trip,id',
            'id.*'             => 'nullable|integer',
            'waktu.*'          => 'required|date_format:H:i',
            'nama_aktivitas.*' => 'nullable|string|max:255',
            'prioritas.*'      => 'nullable|in:Urgensi,Normal,Santai',
            'status.*'         => 'required|in:Done,Pending,Batal,Belum Dijalankan,Masih dijalankan',
            'catatan.*'        => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'trip_id.required'          => 'Trip wajib dipilih',
            'trip_id.exists'            => 'Trip tidak valid',
            'waktu.*.required'          => 'Jam wajib diisi',
            'waktu.*.date_format'       => 'Format jam tidak valid',
            'nama_aktivitas.*.required' => 'Nama aktivitas wajib diisi',
            'nama_aktivitas.*.max'      => 'Nama aktivitas terlalu panjang',
            'prioritas.*.required'      => 'Prioritas wajib dipilih',
            'prioritas.*.in'            => 'Prioritas tidak valid',
            'status.*.required'         => 'Status wajib dipilih',
            'status.*.in'               => 'Status tidak valid',
        ];
    }
}
