<?php

namespace App\Http\Requests\Mahasiswa;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EditMahasiswaRequest extends FormRequest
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
            'stambuk' => [
                'required',
                'string',
                'max:11',
                Rule::unique('mst_mahasiswa', 'stambuk')->ignore($this->mahasiswa),
            ],
            'name' => [
                'required',
                'string',
                'max:100',
            ],
            'jurusan' => [
                'required',
                'string',
                'max:100',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'stambuk.required' => 'Stambuk wajib diisi.',
            'stambuk.string' => 'Stambuk harus berupa string.',
            'stambuk.max' => 'Stambuk tidak boleh lebih dari 11 karakter.',
            'stambuk.unique' => 'Stambuk sudah digunakan.',

            'name.required' => 'Nama wajib diisi.',
            'name.string' => 'Nama harus berupa string.',
            'name.max' => 'Nama tidak boleh lebih dari 100 karakter.',

            'jurusan.required' => 'Jurusan wajib diisi.',
            'jurusan.string' => 'Jurusan harus berupa string.',
            'jurusan.max' => 'Jurusan tidak boleh lebih dari 100 karakter.',
        ];
    }
}
