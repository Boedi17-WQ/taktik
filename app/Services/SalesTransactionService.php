<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Exception;
use Illuminate\Support\Facades\DB;

class SalesTransactionService
{
    /**
     * Create a new sales transaction.
     *
     * @param array $data
     * @return Sale
     * @throws Exception
     */
    public function createTransaction(array $data): Sale
    {
        return DB::transaction(function () use ($data) {
            $subtotal = 0;
            $discount = isset($data['discount']) ? (float)$data['discount'] : 0;
            $saleDetailsData = [];

            // Process each item
            foreach ($data['items'] as $item) {
                $product = Product::lockForUpdate()->find($item['product_id']);

                if (!$product) {
                    throw new Exception("Produk dengan ID {$item['product_id']} tidak ditemukan.");
                }

                $quantity = (int)$item['quantity'];

                if ($quantity <= 0) {
                    throw new Exception("Kuantitas untuk produk {$product->name} harus lebih dari 0.");
                }

                if ($product->stock < $quantity) {
                    throw new Exception("Stok produk {$product->name} tidak mencukupi. (Sisa: {$product->stock})");
                }

                // Calculate subtotal for this item using current DB price
                $itemSubtotal = $product->price * $quantity;
                $subtotal += $itemSubtotal;

                // Reduce stock
                $product->stock -= $quantity;
                $product->save();

                $saleDetailsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price,
                    'subtotal' => $itemSubtotal,
                ];
            }

            $totalAmount = $subtotal - $discount;
            if ($totalAmount < 0) {
                $totalAmount = 0;
            }

            // Generate unique invoice number: INV-YYYYMMDD-His-uniqid
            $invoiceNumber = 'INV-' . date('Ymd-His') . '-' . strtoupper(substr(uniqid(), -4));

            $sale = Sale::create([
                'invoice_number' => $invoiceNumber,
                'customer_id' => $data['customer_id'],
                'user_id' => auth()->id(),
                'sale_date' => $data['sale_date'],
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total_amount' => $totalAmount,
                'payment_status' => $data['payment_status'] ?? 'Lunas',
            ]);

            // Save sale details
            foreach ($saleDetailsData as $detail) {
                $sale->saleDetails()->create($detail);
            }

            return $sale;
        });
    }
}
