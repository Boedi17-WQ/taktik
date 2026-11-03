<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:30',
                'regex:/\A[\p{L} ]+\z/u',
                'unique:categories,name',
            ],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $rawName = $this->input('name');
            if (is_string($rawName) && trim($rawName) === '') {
                $validator->errors()->add('name', 'Nama kategori wajib diisi.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.string' => 'Nama kategori hanya boleh berisi huruf dan spasi.',
            'name.regex' => 'Nama kategori hanya boleh berisi huruf dan spasi.',
            'name.max' => 'Nama kategori maksimal 30 karakter.',
            'name.unique' => 'Nama kategori sudah digunakan, silakan gunakan nama lain.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nama kategori',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('name') && is_string($this->name)) {
            $trimmedName = trim(preg_replace('/\s+/', ' ', $this->name));
            $this->merge(['name' => $trimmedName]);
        }
    }
}
