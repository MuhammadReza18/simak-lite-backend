<?php

namespace App\Http\Requests\MataKuliah;

use App\Models\MataKuliah;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMataKuliahRequest extends FormRequest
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
        $matkul = $this->route('matkul');
        $matkulId = $matkul instanceof MataKuliah ? $matkul->id : $matkul;

        return [
            'dosen_id' => ['sometimes', 'required', 'integer', 'exists:dosens,id'],
            'kode' => ['sometimes', 'required', 'string', 'max:20', Rule::unique('mata_kuliahs', 'kode')->ignore($matkulId)],
            'nama' => ['sometimes', 'required', 'string', 'max:100'],
            'sks' => ['sometimes', 'required', 'integer', 'min:1', 'max:6'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'dosen_id.exists' => 'Dosen yang dipilih tidak ditemukan.',
            'kode.unique' => 'Kode mata kuliah sudah digunakan.',
            'sks.integer' => 'SKS harus berupa angka.',
            'sks.min' => 'SKS minimal 1.',
            'sks.max' => 'SKS maksimal 6.',
        ];
    }
}
