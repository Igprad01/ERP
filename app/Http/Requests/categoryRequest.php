<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class categoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama' => 'required',
            'type' => 'required|in:income,expense',
            'warna' => 'required',
            'deskripsi' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama wajib diisi',
            'type.required' => 'Tipe kategori wajib dipilih',
            'warna.required' => 'Warna wajib diisi',
            'deskripsi.required' => 'Deskripsi wajib diisi',
        ];
    }
}
