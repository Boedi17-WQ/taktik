<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaults = [
            // Toko / Bisnis
            ['key' => 'store_name', 'value' => 'TAKTIK TOKO SEMBAKO', 'group' => 'store'],
            ['key' => 'store_address', 'value' => 'Jl. Raya Pasar Sembako No. 17', 'group' => 'store'],
            ['key' => 'store_phone', 'value' => '0812-3456-7890', 'group' => 'store'],
            ['key' => 'receipt_footer', 'value' => 'Terima Kasih Atas Kunjungan Anda! Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.', 'group' => 'store'],

            // Preferensi Kasir & Operasional
            ['key' => 'default_payment_method', 'value' => 'Tunai', 'group' => 'pos'],
            ['key' => 'default_min_stock', 'value' => '5', 'group' => 'pos'],
            ['key' => 'debt_due_days', 'value' => '14', 'group' => 'pos'],
            ['key' => 'app_currency', 'value' => 'IDR', 'group' => 'general'],
        ];

        foreach ($defaults as $item) {
            Setting::firstOrCreate(
                ['key' => $item['key']],
                ['value' => $item['value'], 'group' => $item['group']]
            );
        }
    }
}
