<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $customerId = $this->customer ? $this->customer->id : null;

        return [
            'name' => [
                'required',
                'string',
                'max:30',
                'regex:/\A[\p{L} ]+\z/u',
            ],
            'phone' => [
                'nullable',
                'string',
                'min:10',
                'max:15',
                'regex:/\A[0-9]{10,15}\z/',
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('customers', 'email')->ignore($customerId),
            ],
            'address' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $rawName = $this->input('name');
            if (is_string($rawName) && trim($rawName) === '') {
                $validator->errors()->add('name', 'Nama lengkap wajib diisi.');
            }

            $rawAddress = $this->input('address');
            if (is_string($rawAddress) && strlen($rawAddress) > 0 && trim($rawAddress) === '') {
                $validator->errors()->add('address', 'Alamat tidak boleh hanya berupa spasi.');
            }
        });
    }

    public function validated($key = null, $default = null): mixed
    {
        $data = parent::validated($key, $default);

        if (is_array($data) && array_key_exists('address', $data)) {
            if (is_string($data['address'])) {
                $trimmed = trim($data['address']);
                $data['address'] = $trimmed !== '' ? $trimmed : null;
            }
        }

        return $data;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.string' => 'Nama hanya boleh berisi huruf dan spasi.',
            'name.regex' => 'Nama hanya boleh berisi huruf dan spasi.',
            'name.max' => 'Nama lengkap maksimal 30 karakter.',
            'phone.regex' => 'Nomor WhatsApp hanya boleh berisi angka.',
            'phone.min' => 'Nomor WhatsApp harus terdiri dari 10–15 digit.',
            'phone.max' => 'Nomor WhatsApp harus terdiri dari 10–15 digit.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email pelanggan sudah terdaftar dalam sistem.',
            'email.max' => 'Alamat email tidak boleh lebih dari 255 karakter.',
            'address.max' => 'Alamat terlalu panjang.',
            'address.string' => 'Alamat pelanggan harus berupa teks.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nama lengkap',
            'phone' => 'Nomor WhatsApp',
            'email' => 'Alamat email',
            'address' => 'Alamat pelanggan',
        ];
    }

    protected function prepareForValidation(): void
    {
        $data = [];

        if ($this->has('name') && is_string($this->name)) {
            // Clean excess multiple spaces between words and trim edges
            $trimmedName = trim(preg_replace('/\s+/', ' ', $this->name));
            $data['name'] = $trimmedName;
        }

        if ($this->has('phone') && is_string($this->phone)) {
            $trimmedPhone = trim($this->phone);
            $data['phone'] = $trimmedPhone !== '' ? $trimmedPhone : null;
        }

        if ($this->has('email') && is_string($this->email)) {
            $trimmedEmail = trim($this->email);
            $data['email'] = $trimmedEmail !== '' ? strtolower($trimmedEmail) : null;
        }

        if ($this->has('address') && is_string($this->address)) {
            $data['address'] = $this->address;
        }

        if (! empty($data)) {
            $this->merge($data);
        }
    }
}
