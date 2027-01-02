<?php

namespace App\Http\Requests\Dosen;

use App\Models\Dosen;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDosenRequest extends FormRequest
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
        $dosen = $this->route('dosen');
        $dosenId = $dosen instanceof Dosen ? $dosen->id : $dosen;

        return [
            'nip' => ['sometimes', 'required', 'string', 'max:20', Rule::unique('dosens', 'nip')->ignore($dosenId)],
            'nama' => ['sometimes', 'required', 'string', 'max:100'],
            'prodi' => ['sometimes', 'required', 'string', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nip.required' => 'NIP wajib diisi.',
            'nip.unique' => 'NIP sudah digunakan dosen lain.',
            'nama.required' => 'Nama dosen wajib diisi.',
            'prodi.required' => 'Program studi wajib diisi.',
        ];
    }
}
