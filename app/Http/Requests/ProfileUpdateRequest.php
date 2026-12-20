<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],

            // Foto - support 2 nama biar nyambung sama blade & controller
            // Blade baru pakai 'foto', blade lama / Breeze pakai 'photo'
            'foto' => ['nullable', 'image', 'max:2048'],
            'photo' => ['nullable', 'image', 'max:2048'],

            'nim' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'program_studi' => ['nullable', 'string', 'max:255'],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'no_telepon' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'foto.image' => 'Foto profil harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 2MB.',
            'photo.image' => 'Foto profil harus berupa gambar.',
            'photo.max' => 'Ukuran foto maksimal 2MB.',
            'nim.unique' => 'NIM sudah dipakai akun lain.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'no_telepon.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, tanda + dan -.',
        ];
    }
}