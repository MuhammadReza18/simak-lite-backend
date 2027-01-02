<?php

namespace App\Http\Requests\Mahasiswa;

use App\Models\Mahasiswa;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $mahasiswa = $this->route('mahasiswa');

        if (! $mahasiswa instanceof Mahasiswa) {
            return false;
        }

        return $this->user()?->can('update', $mahasiswa) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $mahasiswa = $this->route('mahasiswa');
        $mahasiswaId = $mahasiswa instanceof Mahasiswa ? $mahasiswa->id : $mahasiswa;

        return [
            'user_id' => ['sometimes', 'nullable', 'integer', 'exists:users,id', Rule::unique('mahasiswas', 'user_id')->ignore($mahasiswaId)],
            'nim' => ['sometimes', 'required', 'string', 'max:20', Rule::unique('mahasiswas', 'nim')->ignore($mahasiswaId)],
            'nama' => ['sometimes', 'required', 'string', 'max:100'],
            'prodi' => ['sometimes', 'required', 'string', 'max:100'],
            'semester' => ['sometimes', 'required', 'integer', 'min:1', 'max:14'],
            'email' => ['sometimes', 'required', 'string', 'email', 'max:100', Rule::unique('mahasiswas', 'email')->ignore($mahasiswaId)],
            'status' => ['sometimes', 'required', 'string', Rule::in(['aktif', 'cuti', 'nonaktif', 'lulus'])],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah digunakan mahasiswa lain.',
            'nama.required' => 'Nama mahasiswa wajib diisi.',
            'prodi.required' => 'Program studi wajib diisi.',
            'semester.integer' => 'Semester harus berupa angka.',
            'semester.min' => 'Semester minimal 1.',
            'semester.max' => 'Semester maksimal 14.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan mahasiswa lain.',
            'status.in' => 'Status harus salah satu dari: aktif, cuti, nonaktif, lulus.',
        ];
    }
}
