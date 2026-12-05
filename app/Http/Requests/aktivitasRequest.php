<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Trip;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class aktivitasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = $this->user()->id;
        $trip = Trip::where('user_id', $user)->find($this->input('trip_id'));
        $rentang_tanggal = $trip
            ? ['after_or_equal:' . $trip->tanggal_mulai->format('Y-m-d'), 'before_or_equal:' . $trip->tanggal_akhir->format('Y-m-d')]
            : [];

        return [
            'trip_id'          => ['required', Rule::exists('table_trip', 'id')->where('user_id', $user),],
            'id.*'             => 'nullable|integer',
            'tanggal.*'        => array_merge(['required', 'date'], $rentang_tanggal),
            'waktu.*'          => 'required|date_format:H:i',
            'nama_aktivitas.*' => 'nullable|string|max:255',
            'prioritas.*'      => 'nullable|in:Urgensi,Normal,Santai',
            'status.*'         => 'required|in:Done,Pending,Batal,Belum Dijalankan,Masih dijalankan',
            'catatan.*'        => 'nullable|string|max:255',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $prioritas = $this->input('prioritas', []);

            foreach ($this->input('nama_aktivitas', []) as $i => $nama) {
                if (trim((string) $nama) !== '' && blank($prioritas[$i] ?? null)) {
                    $validator->errors()->add('prioritas.' . $i, 'Prioritas wajib dipilih');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'trip_id.required'          => 'Trip wajib dipilih',
            'trip_id.exists'            => 'Trip tidak valid',
            'tanggal.*.required'        => 'Tanggal wajib diisi',
            'tanggal.*.date'            => 'Format tanggal tidak valid',
            'tanggal.*.after_or_equal'  => 'Tanggal tidak boleh sebelum tanggal mulai trip',
            'tanggal.*.before_or_equal' => 'Tanggal tidak boleh melewati tanggal akhir trip',
            'waktu.*.required'          => 'Jam wajib diisi',
            'waktu.*.date_format'       => 'Format jam tidak valid',
            'nama_aktivitas.*.max'      => 'Nama aktivitas terlalu panjang',
            'prioritas.*.in'            => 'Prioritas tidak valid',
            'status.*.required'         => 'Status wajib dipilih',
            'status.*.in'               => 'Status tidak valid',
        ];
    }
}
