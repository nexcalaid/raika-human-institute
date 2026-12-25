<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:permanen,bulanan'],
            'category' => ['required', 'in:kesadaran,afirmasi,relasi'],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'instructor_name' => ['required', 'string', 'max:255'],
            'instructor_title' => ['nullable', 'string', 'max:255'],
            'duration_minutes' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
