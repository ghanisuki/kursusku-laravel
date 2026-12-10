<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $course = $this->route('course');

        return [
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('courses', 'code')->ignore($course),
            ],
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'fee' => ['required', 'integer', 'min:0'],
            'quota' => ['required', 'integer', 'between:1,500'],
            'start_date' => ['required', 'date'],
            'status' => ['required', 'in:draft,open,closed'],
            'instructor' => ['nullable', 'string', 'max:100'],
            'duration' => ['nullable', 'string', 'max:50'],
            'level' => ['nullable', 'in:Pemula,Menengah,Lanjut'],
            'learning_points' => ['nullable', 'string', 'max:2000'],
            'cover' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'icon' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
        ];
    }

    public function messages(): array
    {
        return [
            'level.in' => 'Level harus Pemula, Menengah, atau Lanjut.',
            'cover.image' => 'Cover harus berupa gambar.',
            'cover.mimes' => 'Cover harus berformat JPG, JPEG, PNG, atau WEBP.',
            'cover.max' => 'Ukuran cover maksimal 3 MB.',
            'cover.uploaded' => 'Cover gagal diunggah. Pastikan ukurannya maksimal 3 MB.',
            'icon.image' => 'Icon harus berupa gambar.',
            'icon.mimes' => 'Icon harus berformat JPG, JPEG, PNG, atau WEBP.',
            'icon.max' => 'Ukuran icon maksimal 1 MB.',
            'icon.uploaded' => 'Icon gagal diunggah. Pastikan ukurannya maksimal 1 MB.',
        ];
    }
}
