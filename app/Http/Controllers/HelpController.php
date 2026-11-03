<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HelpController extends Controller
{
    /**
     * Display the Help & Documentation Center.
     */
    public function index(): View
    {
        $faqs = [
            [
                'category' => 'Transaksi & Kasir POS',
                'question' => 'Bagaimana cara melayani pembeli yang membeli kemasan grosir (Dus, Bal, Karton)?',
                'answer' => 'Pada halaman kasir POS (Operasional > Transaksi > Buat), pilih produk terlebih dahulu. Setelah produk dipilih, kolom "Satuan Jual" akan otomatis menampilkan pilihan kemasan grosir yang tersedia (misalnya Dus atau Bal). Pilih kemasan yang diinginkan, maka harga dan stok fisik otomatis dihitung secara akurat.',
            ],
            [
                'category' => 'Transaksi & Kasir POS',
                'question' => 'Bagaimana cara menggunakan shortcut keyboard kasir untuk mempercepat transaksi?',
                'answer' => 'Kasir dapat menekan tombol F3 untuk menambah baris item belanja baru, F4 untuk otomatis mengisi nominal uang pas tunai sesuai total belanja, dan F8 untuk langsung menyimpan serta menyelesaikan transaksi kasir tanpa perlu mouse.',
            ],
            [
                'category' => 'Buku Kasbon & Piutang',
                'question' => 'Bagaimana cara mencatat transaksi kasbon atau hutang pelanggan?',
                'answer' => 'Saat membuat transaksi di kasir POS, pilih nama pelanggan terdaftar pada dropdown "Pelanggan", lalu ubah "Status Pembayaran" menjadi "Pending / Kasbon". Transaksi tersebut akan otomatis masuk dan tercatat di modul Buku Kasbon pelanggan yang bersangkutan.',
            ],
            [
                'category' => 'Buku Kasbon & Piutang',
                'question' => 'Bagaimana cara menerima cicilan atau pelunasan kasbon?',
                'answer' => 'Buka menu Operasional > Buku Kasbon, klik pada nota kasbon pelanggan yang ingin dibayar. Pada panel sebelah kanan, masukkan nominal uang yang diserahkan pelanggan pada formulir penerimaan pembayaran kasbon, lalu klik "Simpan Pembayaran Kasbon". Sisa piutang akan langsung berkurang seketika.',
            ],
            [
                'category' => 'Katalog Produk Sembako',
                'question' => 'Bagaimana cara mendaftarkan satuan grosir (multi-satuan) pada produk?',
                'answer' => 'Buka menu Operasional > Produk > Tambah Produk (atau Edit Produk). Pada bagian "Satuan Grosir & Kemasan", klik "+ Tambah Kemasan Grosir", lalu tentukan nama kemasan (misal Dus/Bal), faktor konversi isi (berapa pcs eceran), harga jual grosir, dan harga modal grosir.',
            ],
            [
                'category' => 'Struk Thermal & Printer',
                'question' => 'Apakah sistem ini mendukung cetak struk thermal mini?',
                'answer' => 'Ya, sistem mendukung cetak struk thermal standar kasir (58mm dan 80mm). Pada halaman Detail Transaksi, klik tombol "Cetak Struk Thermal". Nama toko, alamat, telepon, dan footer struk dapat disesuaikan sesuka Anda di menu Sistem > Pengaturan.',
            ],
            [
                'category' => 'Analitik Bisnis & AI',
                'question' => 'Bagaimana fitur Rekomendasi AI dan Pusat Keputusan membantu toko?',
                'answer' => 'Sistem secara otomatis menganalisis riwayat transaksi, mendeteksi produk yang paling laris (fast-moving), stok yang tertahan lama (slow-moving), serta tren belanja pelanggan untuk memberikan saran penentuan stok dan strategi promo terbaik.',
            ],
        ];

        $shortcuts = [
            ['key' => 'F3', 'action' => 'Tambah Item Belanja Baru', 'scope' => 'Halaman Kasir POS'],
            ['key' => 'F4', 'action' => 'Set Uang Pas (Total Bayar)', 'scope' => 'Kalkulator Kasir POS'],
            ['key' => 'F8', 'action' => 'Simpan & Finalisasi Transaksi', 'scope' => 'Halaman Kasir POS'],
            ['key' => 'Esc', 'action' => 'Tutup Modal / Batal Dialog', 'scope' => 'Seluruh Halaman'],
        ];

        return view('pages.help.index', compact('faqs', 'shortcuts'));
    }
}
