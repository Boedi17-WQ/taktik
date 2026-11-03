<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Check if categories exist to prevent duplication
        if (Category::count() === 0) {
            $categories = ['Makanan', 'Minuman', 'Snack', 'Sembako', 'Lain-lain'];
            foreach ($categories as $categoryName) {
                Category::create(['name' => $categoryName]);
            }
        }

        // Generate Products if none exist
        if (Product::count() === 0) {
            $categories = Category::all();
            foreach ($categories as $category) {
                Product::factory(5)->create([
                    'category_id' => $category->id,
                ]);
            }
        }

        // Generate or Update Customers with Indonesian names
        $customerList = [
            ['name' => 'Budi Santoso', 'phone' => '081234567801', 'email' => 'budi.santoso@example.com', 'address' => 'Jl. Merdeka No. 12, RT 01/RW 02'],
            ['name' => 'Agus Setiawan', 'phone' => '081234567802', 'email' => 'agus.setiawan@example.com', 'address' => 'Jl. Melati No. 45, RT 02/RW 04'],
            ['name' => 'Bambang Supriyanto', 'phone' => '081234567803', 'email' => 'bambang.supriyanto@example.com', 'address' => 'Jl. Mawar No. 8, Gang Macan'],
            ['name' => 'Slamet Riyadi', 'phone' => '081234567804', 'email' => 'slamet.riyadi@example.com', 'address' => 'Jl. Kenanga No. 23, RT 01/RW 02'],
            ['name' => 'Joko Susilo', 'phone' => '081234567805', 'email' => 'joko.susilo@example.com', 'address' => 'Jl. Diponegoro No. 88'],
            ['name' => 'Eko Prasetyo', 'phone' => '081234567806', 'email' => 'eko.prasetyo@example.com', 'address' => 'Jl. Sudirman No. 15, Blok B3'],
            ['name' => 'Dedi Kurniawan', 'phone' => '081234567807', 'email' => 'dedi.kurniawan@example.com', 'address' => 'Jl. Pahlawan No. 7, RT 03/RW 01'],
            ['name' => 'Haryanto', 'phone' => '081234567808', 'email' => 'haryanto@example.com', 'address' => 'Jl. Anggrek No. 19'],
            ['name' => 'Suparman', 'phone' => '081234567809', 'email' => 'suparman@example.com', 'address' => 'Jl. Cempaka No. 5, RT 05/RW 03'],
            ['name' => 'Sutrisno', 'phone' => '081234567810', 'email' => 'sutrisno@example.com', 'address' => 'Jl. Dahlia No. 31, RT 02/RW 05'],
            ['name' => 'Mulyono', 'phone' => '081234567811', 'email' => 'mulyono@example.com', 'address' => 'Jl. Kartini No. 42'],
            ['name' => 'Wahyudi', 'phone' => '081234567812', 'email' => 'wahyudi@example.com', 'address' => 'Jl. Gajah Mada No. 10'],
            ['name' => 'Suyanto', 'phone' => '081234567813', 'email' => 'suyanto@example.com', 'address' => 'Jl. Hayam Wuruk No. 67, RT 04/RW 02'],
            ['name' => 'Purnomo', 'phone' => '081234567814', 'email' => 'purnomo@example.com', 'address' => 'Jl. Imam Bonjol No. 29'],
            ['name' => 'Ahmad Fauzi', 'phone' => '081234567815', 'email' => 'ahmad.fauzi@example.com', 'address' => 'Jl. Ahmad Yani No. 101, RT 01/RW 06'],
            ['name' => 'Rudi Hartono', 'phone' => '081234567816', 'email' => 'rudi.hartono@example.com', 'address' => 'Jl. Gatot Subroto No. 54'],
            ['name' => 'Suyono', 'phone' => '081234567817', 'email' => 'suyono@example.com', 'address' => 'Jl. MT Haryono No. 18, RT 03/RW 04'],
            ['name' => 'Taufik Hidayat', 'phone' => '081234567818', 'email' => 'taufik.hidayat@example.com', 'address' => 'Jl. Pemuda No. 72'],
            ['name' => 'Heri Susanto', 'phone' => '081234567819', 'email' => 'heri.susanto@example.com', 'address' => 'Jl. Veteran No. 33, RT 02/RW 01'],
            ['name' => 'Triyono', 'phone' => '081234567820', 'email' => 'triyono@example.com', 'address' => 'Jl. Basuki Rahmat No. 9, RT 06/RW 02'],
        ];

        $existingCustomers = Customer::orderBy('id')->get();
        foreach ($customerList as $index => $data) {
            if (isset($existingCustomers[$index])) {
                $existingCustomers[$index]->update([
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'email' => $data['email'],
                    'address' => $data['address'],
                ]);
            } else {
                Customer::create([
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'email' => $data['email'],
                    'address' => $data['address'],
                    'registered_at' => now()->subDays(rand(10, 365)),
                ]);
            }
        }
    }
}
