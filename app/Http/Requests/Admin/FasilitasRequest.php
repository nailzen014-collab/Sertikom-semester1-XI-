<?php

namespace App\Http\Requests\Admin;

use App\Models\Fasilitas;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FasilitasRequest extends FormRequest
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
        /** @var Fasilitas|null $fasilitas */
        $fasilitas = $this->route('fasilitas');

        return [
            'nama' => [
                'required',
                'string',
                'max:255',
                Rule::unique('fasilitas', 'nama')->ignore($fasilitas?->id),
            ],
            'deskripsi' => ['nullable', 'string'],
            'gambar' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
