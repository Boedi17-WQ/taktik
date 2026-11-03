<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePreferencesSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'default_payment_method' => ['required', 'in:Tunai,Transfer,QRIS'],
            'default_min_stock' => ['required', 'integer', 'min:1', 'max:1000'],
            'debt_due_days' => ['required', 'integer', 'min:1', 'max:365'],
        ];
    }

    public function messages(): array
    {
        return [
            'default_payment_method.required' => 'Metode pembayaran default kasir wajib dipilih.',
            'default_payment_method.in' => 'Metode pembayaran default harus berupa Tunai, Transfer, atau QRIS.',
            'default_min_stock.required' => 'Batas peringatan stok menipis wajib diisi.',
            'default_min_stock.integer' => 'Batas peringatan stok menipis harus berupa bilangan bulat.',
            'default_min_stock.min' => 'Batas peringatan stok menipis minimal :min.',
            'default_min_stock.max' => 'Batas peringatan stok menipis maksimal :max.',
            'debt_due_days.required' => 'Batas waktu jatuh tempo kasbon wajib diisi.',
            'debt_due_days.integer' => 'Batas waktu jatuh tempo kasbon harus berupa bilangan bulat.',
            'debt_due_days.min' => 'Batas waktu jatuh tempo minimal :min hari.',
            'debt_due_days.max' => 'Batas waktu jatuh tempo maksimal :max hari.',
        ];
    }

    public function attributes(): array
    {
        return [
            'default_payment_method' => 'Metode pembayaran default',
            'default_min_stock' => 'Batas stok menipis',
            'debt_due_days' => 'Jatuh tempo kasbon',
        ];
    }
}
