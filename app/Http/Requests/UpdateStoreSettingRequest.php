<?php

namespace App\Http\Requests;

use App\Rules\IndonesianPhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStoreSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'store_name' => ['required', 'string', 'max:100'],
            'store_phone' => ['nullable', 'string', 'max:30', new IndonesianPhoneNumber],
            'store_address' => ['nullable', 'string', 'max:255'],
            'receipt_footer' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'store_name.required' => 'Nama toko wajib diisi.',
            'store_name.max' => 'Nama toko tidak boleh lebih dari :max karakter.',
            'store_phone.max' => 'Nomor telepon tidak boleh lebih dari :max karakter.',
            'store_address.max' => 'Alamat toko tidak boleh lebih dari :max karakter.',
            'receipt_footer.max' => 'Pesan footer struk tidak boleh lebih dari :max karakter.',
        ];
    }

    public function attributes(): array
    {
        return [
            'store_name' => 'Nama toko',
            'store_phone' => 'Nomor telepon / WhatsApp toko',
            'store_address' => 'Alamat toko',
            'receipt_footer' => 'Pesan footer struk',
        ];
    }
}
