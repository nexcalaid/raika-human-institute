<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommunityPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:Refleksi Diri,Pertanyaan Kelas,Pengalaman Nyata,Relasi & Keluarga'],
            'body' => ['required', 'string', 'min:10'],
        ];
    }
}
