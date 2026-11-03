<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['nullable', 'exists:customers,id', 'required_if:payment_status,Pending'],
            'sale_date' => ['required', 'date'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'payment_status' => ['required', 'in:Lunas,Pending,Dibatalkan'],
            'payment_method' => ['nullable', 'string', 'in:Tunai,Transfer,QRIS'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.product_unit_id' => ['nullable', 'exists:product_units,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_id.required_if' => 'Pelanggan wajib dipilih jika status transaksi adalah Kasbon (Pending).',
            'customer_id.exists' => 'Pelanggan yang dipilih tidak ditemukan dalam sistem.',
            'sale_date.required' => 'Tanggal transaksi wajib diisi.',
            'sale_date.date' => 'Format tanggal transaksi tidak valid.',
            'discount.numeric' => 'Nilai diskon harus berupa angka valid.',
            'discount.min' => 'Nilai diskon tidak boleh bernilai negatif.',
            'payment_status.required' => 'Status pembayaran wajib dipilih.',
            'payment_status.in' => 'Status pembayaran harus berupa Lunas, Pending, atau Dibatalkan.',
            'payment_method.in' => 'Metode pembayaran harus Tunai, Transfer Bank, atau QRIS.',
            'paid_amount.numeric' => 'Nominal uang yang diterima harus berupa angka.',
            'paid_amount.min' => 'Nominal uang diterima tidak boleh bernilai negatif.',
            'items.required' => 'Transaksi kasir wajib memiliki minimal 1 item produk.',
            'items.min' => 'Transaksi kasir wajib memiliki minimal 1 item produk.',
            'items.*.product_id.required' => 'Produk pada baris transaksi belum dipilih.',
            'items.*.product_id.exists' => 'Produk yang dipilih tidak valid atau sudah tidak tersedia.',
            'items.*.quantity.required' => 'Jumlah kuantitas belanja wajib diisi.',
            'items.*.quantity.integer' => 'Jumlah kuantitas belanja harus berupa angka bulat.',
            'items.*.quantity.min' => 'Jumlah kuantitas pembelian minimal 1.',
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_id' => 'Pelanggan',
            'sale_date' => 'Tanggal transaksi',
            'discount' => 'Diskon',
            'payment_status' => 'Status pembayaran',
            'payment_method' => 'Metode pembayaran',
            'paid_amount' => 'Nominal uang diterima',
            'items' => 'Daftar produk belanja',
            'items.*.product_id' => 'Produk',
            'items.*.quantity' => 'Jumlah kuantitas',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('items') && is_array($this->input('items'))) {
            $items = $this->input('items');
            foreach ($items as $k => $item) {
                if (empty($item['product_unit_id'])) {
                    $items[$k]['product_unit_id'] = null;
                }
            }
            $this->merge(['items' => $items]);
        }
    }
}
