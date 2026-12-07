<?php

namespace App\Http\Requests;

use App\Enums\Enums\Status;
use App\Models\Trip;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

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
        if ($this->routeIs('finansial.breakdown')) {
            return [
                'trip_id' => [
                    'nullable',
                    Rule::exists('table_trip', 'id')->where('user_id', $this->user()->id),
                ],
                'nominal' => ['nullable', 'array'],
                'nominal.*' => ['nullable', 'numeric', 'min:0'],
            ];
        }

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
            'total_cost' => 'required|numeric|gte:0',
            'status' => ['required', Rule::in(Status::status())],
            'catatan' => 'nullable|string',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        if (! $this->routeIs('finansial.breakdown')) {
            return;
        }

        $validator->after(function (Validator $validator) {
            $finansial = $this->user()->finansials()->find($this->route('id'));

            if (! $finansial) {
                return;
            }

            $tripId = $finansial->trip_id ?: $this->input('trip_id');

            if (! $tripId) {
                $validator->errors()->add('trip_id', 'Pilih trip terlebih dahulu');

                return;
            }

            $trip = $finansial->trip
                ?? Trip::where('user_id', $this->user()->id)->find($tripId);
            $tripActivities = $trip ? $trip->activities()->pluck('id')->all() : [];

            foreach ($this->input('nominal', []) as $activityId => $value) {
                if (! in_array((int) $activityId, $tripActivities, true)) {
                    $validator->errors()->add('nominal.' . $activityId, 'Aktivitas tidak valid');
                }
            }
        });
    }

    public function messages(): array
    {
        if ($this->routeIs('finansial.breakdown')) {
            return [
                'trip_id.exists' => 'Trip tidak valid',
                'nominal.required' => 'Rincian nominal wajib diisi',
                'nominal.*.numeric' => 'Nominal harus berupa angka',
                'nominal.*.min' => 'Nominal tidak boleh negatif',
            ];
        }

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
            'total_cost.gte' => 'Nominal tidak boleh negatif',
            'status.required' => 'Status wajib dipilih',
            'status.in' => 'Status tidak valid',
        ];
    }
}
