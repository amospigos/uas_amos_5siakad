<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('mahasiswa')?->id;
        return [
            'nim' => 'required|string|max:20|unique:mahasiswa,nim,' . $id,
            'nama_lengkap' => 'required|string|max:100',
            'prodi' => 'required|string|max:50',
            'semester_aktif' => 'required|integer|min:1|max:14',
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'foto_profil.image' => 'File harus berupa gambar.',
            'foto_profil.mimes' => 'Format foto harus JPG atau PNG.',
            'foto_profil.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
