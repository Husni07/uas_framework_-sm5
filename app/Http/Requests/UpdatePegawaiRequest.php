<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdatePegawaiRequest extends StorePegawaiRequest
{
    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'nip' => [
                'required',
                'string',
                'max:30',
                Rule::unique('pegawais', 'nip')->ignore($this->route('pegawai')),
            ],
            'nama' => ['required', 'string', 'max:150'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'alamat' => ['required', 'string', 'max:5000'],
            'no_hp' => ['required', 'string', 'max:20'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('pegawais', 'email')->ignore($this->route('pegawai')),
            ],
            'jabatan' => ['required', 'string', 'max:100'],
            'departemen' => ['required', 'string', 'max:100'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'extensions:jpg,jpeg,png', 'max:2048'],
        ];
    }
}
