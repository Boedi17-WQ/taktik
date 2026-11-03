<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use App\Models\SaleDetail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Command\Command as SymfonyCommand;

class ImportSembakoCatalogCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'taktik:import-sembako-catalog {--dry-run : Run without making database changes}';

    /**
     * The console command description.
     */
    protected $description = 'Import 25 realistic sembako products idempotently and safely archive historical items';

    /**
     * The 25 Sembako products dataset.
     */
    public static function getSembakoDataset(): array
    {
        return [
            [
                'category' => 'Beras & Bahan Pokok',
                'name' => 'Beras SPHP Bulog',
                'price' => 65000,
                'cost_price' => 58000,
                'stock' => 30,
                'minimum_stock' => 8,
                'unit' => 'Karung 5 kg',
            ],
            [
                'category' => 'Beras & Bahan Pokok',
                'name' => 'Beras Premium Raja Lezat',
                'price' => 78000,
                'cost_price' => 68000,
                'stock' => 15,
                'minimum_stock' => 5,
                'unit' => 'Karung 5 kg',
            ],
            [
                'category' => 'Minyak & Pemanis',
                'name' => 'Minyak Goreng MinyaKita',
                'price' => 17000,
                'cost_price' => 15000,
                'stock' => 40,
                'minimum_stock' => 10,
                'unit' => 'Botol/pouch 1 liter',
            ],
            [
                'category' => 'Minyak & Pemanis',
                'name' => 'Minyak Goreng Bimoli',
                'price' => 23000,
                'cost_price' => 20000,
                'stock' => 24,
                'minimum_stock' => 6,
                'unit' => 'Botol/pouch 1 liter',
            ],
            [
                'category' => 'Minyak & Pemanis',
                'name' => 'Gula Pasir Gulaku',
                'price' => 18500,
                'cost_price' => 16500,
                'stock' => 25,
                'minimum_stock' => 7,
                'unit' => 'Kemasan 1 kg',
            ],
            [
                'category' => 'Beras & Bahan Pokok',
                'name' => 'Telur Ayam Ras',
                'price' => 30000,
                'cost_price' => 26500,
                'stock' => 20,
                'minimum_stock' => 5,
                'unit' => 'Per kilogram',
            ],
            [
                'category' => 'Bahan Dapur',
                'name' => 'Tepung Terigu Segitiga Biru',
                'price' => 13500,
                'cost_price' => 11500,
                'stock' => 18,
                'minimum_stock' => 5,
                'unit' => 'Kemasan 1 kg',
            ],
            [
                'category' => 'Bahan Dapur',
                'name' => 'Garam Dapur Beryodium Cap Kapal',
                'price' => 3000,
                'cost_price' => 2200,
                'stock' => 35,
                'minimum_stock' => 10,
                'unit' => 'Kemasan 250 gram',
            ],
            [
                'category' => 'Bahan Dapur',
                'name' => 'Penyedap Rasa Royco Ayam',
                'price' => 1000,
                'cost_price' => 750,
                'stock' => 50,
                'minimum_stock' => 15,
                'unit' => 'Sachet 8 gram',
            ],
            [
                'category' => 'Bahan Dapur',
                'name' => 'Kecap Manis Bango',
                'price' => 7500,
                'cost_price' => 6200,
                'stock' => 20,
                'minimum_stock' => 5,
                'unit' => 'Botol 135 ml',
            ],
            [
                'category' => 'Bahan Dapur',
                'name' => 'Saus Sambal ABC Extra Pedas',
                'price' => 8000,
                'cost_price' => 6800,
                'stock' => 18,
                'minimum_stock' => 5,
                'unit' => 'Botol 135 ml',
            ],
            [
                'category' => 'Bahan Dapur',
                'name' => 'Santan Kelapa Instan Kara',
                'price' => 8500,
                'cost_price' => 7200,
                'stock' => 14,
                'minimum_stock' => 4,
                'unit' => 'Kemasan 200 ml',
            ],
            [
                'category' => 'Bahan Dapur',
                'name' => 'Margarin Blue Band Serbaguna',
                'price' => 9500,
                'cost_price' => 8000,
                'stock' => 16,
                'minimum_stock' => 4,
                'unit' => 'Kemasan 200 gram',
            ],
            [
                'category' => 'Bahan Dapur',
                'name' => 'Bumbu Instan Racik Indofood',
                'price' => 3000,
                'cost_price' => 2300,
                'stock' => 40,
                'minimum_stock' => 12,
                'unit' => 'Sachet sekitar 20 gram',
            ],
            [
                'category' => 'Makanan Instan',
                'name' => 'Indomie Goreng Spesial',
                'price' => 3500,
                'cost_price' => 2900,
                'stock' => 100,
                'minimum_stock' => 24,
                'unit' => '1 bungkus',
            ],
            [
                'category' => 'Makanan Instan',
                'name' => 'Mie Sedaap Soto',
                'price' => 3000,
                'cost_price' => 2500,
                'stock' => 80,
                'minimum_stock' => 20,
                'unit' => '1 bungkus',
            ],
            [
                'category' => 'Makanan Instan',
                'name' => 'Sosis So Nice Ready to Eat',
                'price' => 6000,
                'cost_price' => 5000,
                'stock' => 25,
                'minimum_stock' => 6,
                'unit' => 'Asumsi 1 kemasan kecil sekitar 3 pcs',
            ],
            [
                'category' => 'Minuman & Susu',
                'name' => 'Kopi Kapal Api Mantap',
                'price' => 1500,
                'cost_price' => 1200,
                'stock' => 60,
                'minimum_stock' => 18,
                'unit' => '1 sachet',
            ],
            [
                'category' => 'Minuman & Susu',
                'name' => 'Kopi Good Day Mocacinno',
                'price' => 2000,
                'cost_price' => 1600,
                'stock' => 60,
                'minimum_stock' => 18,
                'unit' => '1 sachet sekitar 20 gram',
            ],
            [
                'category' => 'Minuman & Susu',
                'name' => 'Teh Celup SariWangi',
                'price' => 11000,
                'cost_price' => 9000,
                'stock' => 12,
                'minimum_stock' => 3,
                'unit' => 'Asumsi 1 kotak isi 25 kantong',
            ],
            [
                'category' => 'Minuman & Susu',
                'name' => 'Susu Kental Manis Frisian Flag',
                'price' => 14000,
                'cost_price' => 12000,
                'stock' => 16,
                'minimum_stock' => 4,
                'unit' => 'Asumsi kaleng 370 gram',
            ],
            [
                'category' => 'Kebersihan & Perawatan Diri',
                'name' => 'Deterjen Rinso Anti Noda',
                'price' => 20000,
                'cost_price' => 17500,
                'stock' => 12,
                'minimum_stock' => 3,
                'unit' => 'Asumsi kemasan 770 gram',
            ],
            [
                'category' => 'Kebersihan & Perawatan Diri',
                'name' => 'Sabun Cuci Piring Sunlight',
                'price' => 18000,
                'cost_price' => 15500,
                'stock' => 14,
                'minimum_stock' => 4,
                'unit' => 'Asumsi kemasan 755 ml',
            ],
            [
                'category' => 'Kebersihan & Perawatan Diri',
                'name' => 'Sabun Mandi Lifebuoy',
                'price' => 5000,
                'cost_price' => 4000,
                'stock' => 25,
                'minimum_stock' => 6,
                'unit' => 'Asumsi batang 110 gram',
            ],
            [
                'category' => 'Kebersihan & Perawatan Diri',
                'name' => 'Pasta Gigi Pepsodent',
                'price' => 13000,
                'cost_price' => 11000,
                'stock' => 15,
                'minimum_stock' => 4,
                'unit' => 'Asumsi kemasan 120 gram',
            ],
        ];
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $isDryRun = $this->option('dry-run');

        $this->info('=== TAKTIK: IMPORT KATALOG 25 PRODUK SEMBAKO ===');
        if ($isDryRun) {
            $this->warn('[DRY-RUN MODE]: Tidak ada perubahan yang disimpan ke database.');
        }

        $dataset = self::getSembakoDataset();
        $this->line('Memproses '.count($dataset).' produk sembako...');

        DB::beginTransaction();
        try {
            // 1. Process Categories
            $categoriesMap = [];
            foreach ($dataset as $item) {
                $catName = trim($item['category']);
                if (! isset($categoriesMap[$catName])) {
                    $category = Category::firstOrCreate(['name' => $catName]);
                    $categoriesMap[$catName] = $category->id;
                }
            }
            $this->info('Kategori berhasil disinkronkan ('.count($categoriesMap).' kategori aktif).');

            // 2. Process / Upsert 25 Sembako Products
            $processedProductIds = [];
            $tableRows = [];

            foreach ($dataset as $index => $item) {
                $name = trim($item['name']);
                $categoryId = $categoriesMap[$item['category']];
                $price = (float) $item['price'];
                $costPrice = (float) ($item['cost_price'] ?? round($price * 0.82));
                $stock = (int) $item['stock'];
                $minStock = (int) $item['minimum_stock'];
                $unit = trim($item['unit']);

                // Description includes package and verification notice
                $description = "Kemasan/Satuan: {$unit}. [PERLU DIVERIFIKASI]: Harga jual (Rp ".number_format($price, 0, ',', '.').") dan stok awal ({$stock}) merupakan estimasi awal sistem. Harap verifikasi stok fisik dan harga pasar toko sebelum operasional.";

                // Find existing product by normalized name
                $product = Product::whereRaw('LOWER(name) = ?', [strtolower($name)])->first();

                if ($product) {
                    $action = 'Diperbarui';
                    $product->update([
                        'category_id' => $categoryId,
                        'name' => $name,
                        'price' => $price,
                        'cost_price' => $costPrice,
                        'stock' => $stock,
                        'minimum_stock' => $minStock,
                        'description' => $description,
                        'is_active' => true,
                        'verification_status' => 'PERLU_VERIFIKASI',
                    ]);
                } else {
                    $action = 'Ditambahkan';
                    $product = Product::create([
                        'category_id' => $categoryId,
                        'name' => $name,
                        'price' => $price,
                        'cost_price' => $costPrice,
                        'stock' => $stock,
                        'minimum_stock' => $minStock,
                        'description' => $description,
                        'is_active' => true,
                        'verification_status' => 'PERLU_VERIFIKASI',
                    ]);
                }

                $processedProductIds[] = $product->id;

                $tableRows[] = [
                    $index + 1,
                    $product->id,
                    $product->name,
                    $item['category'],
                    'Rp '.number_format($price, 0, ',', '.'),
                    $stock,
                    $minStock,
                    $unit,
                    'PERLU DIVERIFIKASI',
                    $action,
                ];
            }

            // 3. Handle Old / Unused Products safely
            $oldProducts = Product::whereNotIn('id', $processedProductIds)->get();
            $archivedCount = 0;
            $deletedCount = 0;

            foreach ($oldProducts as $oldProduct) {
                // Check if old product has historical sales in sale_details
                $hasHistoricalSales = SaleDetail::where('product_id', $oldProduct->id)->exists();

                if ($hasHistoricalSales) {
                    // MUST PRESERVE: Archive by setting is_active = false
                    $oldProduct->update([
                        'is_active' => false,
                        'description' => '[HISTORIS - DIARSIPKAN]: '.($oldProduct->description ?? 'Produk lama berkait transaksi historis.'),
                    ]);
                    $archivedCount++;
                    $this->line("Produk ID {$oldProduct->id} ('{$oldProduct->name}') memiliki referensi transaksi. Diarsipkan secara aman (is_active = false).");
                } else {
                    // Safe to delete because no transactions refer to it
                    $oldProduct->delete();
                    $deletedCount++;
                    $this->line("Produk ID {$oldProduct->id} ('{$oldProduct->name}') tidak memiliki transaksi. Dihapus dari katalog.");
                }
            }

            if ($isDryRun) {
                DB::rollBack();
                $this->warn('DRY RUN: Perubahan dibatalkan.');
            } else {
                DB::commit();
                $this->info('PERUBAHAN BERHASIL DISIMPAN KE DATABASE.');
            }

            $this->newLine();
            $this->table(
                ['No', 'ID', 'Nama Produk', 'Kategori', 'Harga Estimasi', 'Stok', 'Min', 'Satuan', 'Status Verifikasi', 'Aksi'],
                $tableRows
            );

            $this->newLine();
            $this->info('Ringkasan Eksekusi:');
            $this->line('- Produk Aktif Baru: '.count($processedProductIds).' produk (Semua bertatus PERLU DIVERIFIKASI)');
            $this->line("- Produk Lama Diarsipkan (Ada Riwayat Transaksi): {$archivedCount} produk");
            $this->line("- Produk Lama Dihapus (Tanpa Transaksi): {$deletedCount} produk");
            $this->line('- Total Produk Aktif di Sistem: '.Product::where('is_active', true)->count());

            return SymfonyCommand::SUCCESS;
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error('Gagal mengimpor katalog: '.$e->getMessage());

            return SymfonyCommand::FAILURE;
        }
    }
}
