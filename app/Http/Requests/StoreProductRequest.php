<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'name' => [
                'required',
                'string',
                'max:100',
                'regex:#\A[\p{L}\p{N} .,()/&+\-]+\z#u',
            ],
            'unit' => ['nullable', 'string', 'max:50'],
            'price' => ['required', 'numeric', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'minimum_stock' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'units' => ['nullable', 'array'],
            'units.*.unit_name' => ['required_with:units', 'string', 'max:50'],
            'units.*.conversion_factor' => ['required_with:units', 'integer', 'min:2'],
            'units.*.price' => ['required_with:units', 'numeric', 'min:0'],
            'units.*.cost_price' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $rawName = $this->input('name');
            if (is_string($rawName)) {
                $trimmed = trim($rawName);
                if ($trimmed === '') {
                    $validator->errors()->add('name', 'Nama produk wajib diisi.');
                } elseif (preg_match('/^\d+$/', $trimmed)) {
                    $validator->errors()->add('name', 'Nama produk tidak boleh hanya berupa angka.');
                } elseif (! preg_match('/[\p{L}\p{N}]/u', $trimmed)) {
                    $validator->errors()->add('name', 'Nama produk harus memiliki huruf atau angka.');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama produk wajib diisi.',
            'name.string' => 'Nama produk harus berupa teks.',
            'name.regex' => 'Nama produk hanya boleh berisi huruf, angka, spasi, dan tanda baca yang diperbolehkan.',
            'name.max' => 'Nama produk maksimal 100 karakter.',
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid atau tidak ditemukan.',
            'price.required' => 'Harga jual produk wajib diisi.',
            'price.numeric' => 'Harga jual produk harus berupa angka yang valid.',
            'price.min' => 'Harga jual produk tidak boleh bernilai negatif.',
            'cost_price.numeric' => 'Harga modal (HPP) harus berupa angka yang valid.',
            'cost_price.min' => 'Harga modal tidak boleh bernilai negatif.',
            'stock.required' => 'Jumlah stok produk wajib diisi.',
            'stock.integer' => 'Jumlah stok produk harus berupa bilangan bulat.',
            'stock.min' => 'Stok produk tidak boleh bernilai negatif.',
            'minimum_stock.integer' => 'Batas minimum stok harus berupa bilangan bulat.',
            'minimum_stock.min' => 'Batas minimum stok tidak boleh bernilai negatif.',
            'description.max' => 'Deskripsi produk tidak boleh lebih dari :max karakter.',
            'units.*.unit_name.required_with' => 'Nama satuan kemasan grosir wajib diisi.',
            'units.*.conversion_factor.min' => 'Faktor konversi kemasan grosir minimal 2 satuan dasar.',
            'units.*.price.required_with' => 'Harga jual grosir wajib diisi.',
            'units.*.price.min' => 'Harga jual grosir tidak boleh bernilai negatif.',
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => 'Kategori produk',
            'name' => 'Nama produk',
            'unit' => 'Satuan dasar',
            'price' => 'Harga jual',
            'cost_price' => 'Harga modal (HPP)',
            'stock' => 'Stok produk',
            'minimum_stock' => 'Batas minimum stok',
            'description' => 'Deskripsi produk',
            'units' => 'Satuan kemasan grosir',
            'units.*.unit_name' => 'Nama kemasan grosir',
            'units.*.conversion_factor' => 'Isi konversi kemasan',
            'units.*.price' => 'Harga kemasan grosir',
            'units.*.cost_price' => 'Modal kemasan grosir',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('name') && is_string($this->name)) {
            $trimmedName = trim(preg_replace('/\s+/', ' ', $this->name));
            $this->merge(['name' => $trimmedName]);
        }

        if (! $this->has('minimum_stock') || $this->input('minimum_stock') === null || $this->input('minimum_stock') === '') {
            $this->merge([
                'minimum_stock' => 5,
            ]);
        }

        if ($this->has('units') && is_array($this->input('units'))) {
            $filtered = array_filter($this->input('units'), function ($u) {
                return is_array($u) && (! empty($u['unit_name']) || ! empty($u['price']));
            });
            $this->merge(['units' => ! empty($filtered) ? array_values($filtered) : null]);
        }
    }
}
