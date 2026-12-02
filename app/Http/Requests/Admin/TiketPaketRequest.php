<?php

namespace App\Http\Requests\Admin;

use App\Models\TiketPaket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TiketPaketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', Rule::in(array_keys(TiketPaket::KATEGORI))],
            'deskripsi' => ['nullable', 'string'],
            'fasilitas' => ['nullable', 'array'],
            'fasilitas.*' => ['integer', Rule::exists('fasilitas', 'id')],
            'harga' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'kuota_harian' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'tanggal_mulai_penjualan' => ['nullable', 'date'],
            'tanggal_berakhir_penjualan' => ['nullable', 'date', 'after_or_equal:tanggal_mulai_penjualan'],
            'status_aktif' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tanggal_mulai_penjualan.date' => 'Tanggal mulai penjualan tidak valid.',
            'tanggal_berakhir_penjualan.date' => 'Tanggal berakhir penjualan tidak valid.',
            'tanggal_berakhir_penjualan.after_or_equal' => 'Tanggal berakhir penjualan tidak boleh sebelum tanggal mulai.',
        ];
    }
}
