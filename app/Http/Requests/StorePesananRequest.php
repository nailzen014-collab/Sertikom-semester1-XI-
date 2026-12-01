<?php

namespace App\Http\Requests;

use App\Models\Pesanan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePesananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $jumlah = max(1, (int) $this->input('jumlah_tiket', 1));

        if ($jumlah === 1 || ! $this->filled('distribusi_token')) {
            $this->merge(['distribusi_token' => Pesanan::DISTRIBUSI_TOKEN_PER_TIKET]);
        }

        if (! $this->filled('identitas_mode')) {
            $this->merge(['identitas_mode' => Pesanan::IDENTITAS_OTOMATIS]);
        }

        if ($this->input('identitas_mode') === Pesanan::IDENTITAS_MANUAL) {
            $nama = $this->input('nama_pengunjung', []);

            if (is_array($nama)) {
                $this->merge([
                    'nama_pengunjung' => array_map(
                        fn ($nilai) => is_string($nilai) ? trim($nilai) : $nilai,
                        $nama,
                    ),
                ]);
            }
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $jumlah = max(1, (int) $this->input('jumlah_tiket', 1));

        return [
            'tanggal_kunjungan' => ['required', 'date', 'after_or_equal:today'],
            'jumlah_tiket' => ['required', 'integer', 'min:1'],
            'distribusi_token' => ['required', Rule::in(array_keys(Pesanan::DISTRIBUSI_TOKEN))],
            'identitas_mode' => ['required', Rule::in(array_keys(Pesanan::IDENTITAS_MODE))],
            'nama_pengunjung' => [
                'nullable',
                'array',
                Rule::requiredIf(fn (): bool => $this->input('identitas_mode') === Pesanan::IDENTITAS_MANUAL),
                'size:'.$jumlah,
            ],
            'nama_pengunjung.*' => ['required', 'string', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggal_kunjungan.after_or_equal' => 'Tanggal kunjungan tidak boleh sebelum hari ini.',
            'jumlah_tiket.required' => 'Jumlah tiket wajib diisi.',
            'jumlah_tiket.min' => 'Jumlah tiket minimal 1.',
            'distribusi_token.required' => 'Metode distribusi token wajib dipilih.',
            'distribusi_token.in' => 'Metode distribusi token tidak valid.',
            'identitas_mode.required' => 'Metode identitas pengunjung wajib dipilih.',
            'identitas_mode.in' => 'Metode identitas pengunjung tidak valid.',
            'nama_pengunjung.required' => 'Nama setiap pengunjung wajib diisi.',
            'nama_pengunjung.size' => 'Jumlah nama pengunjung harus sama dengan jumlah tiket.',
            'nama_pengunjung.*.required' => 'Nama pengunjung tidak boleh kosong.',
            'nama_pengunjung.*.max' => 'Nama pengunjung maksimal 100 karakter.',
        ];
    }
}
