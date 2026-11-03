<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductUnit;
use App\Models\Sale;
use Exception;
use Illuminate\Support\Facades\DB;

class SalesTransactionService
{
    /**
     * Create a new sales transaction.
     *
     * @throws Exception
     */
    public function createTransaction(array $data): Sale
    {
        return DB::transaction(function () use ($data) {
            $subtotal = 0;
            $discount = isset($data['discount']) ? (float) $data['discount'] : 0;
            $saleDetailsData = [];

            // Process each item
            foreach ($data['items'] as $item) {
                $product = Product::lockForUpdate()->find($item['product_id']);

                if (! $product) {
                    throw new Exception("Produk dengan ID {$item['product_id']} tidak ditemukan.");
                }

                $quantity = (int) $item['quantity'];

                if ($quantity <= 0) {
                    throw new Exception("Kuantitas untuk produk {$product->name} harus lebih dari 0.");
                }

                // Check unit selection (base unit or wholesale unit)
                $productUnit = null;
                if (! empty($item['product_unit_id'])) {
                    $productUnit = ProductUnit::where('product_id', $product->id)->find($item['product_unit_id']);
                }

                $unitName = $productUnit ? $productUnit->unit_name : ($product->unit ?: 'Pcs');
                $conversionFactor = $productUnit ? (int) $productUnit->conversion_factor : 1;
                $unitPrice = $productUnit ? (float) $productUnit->price : (float) $product->price;
                $unitCostPrice = $productUnit
                    ? (float) ($productUnit->cost_price > 0 ? $productUnit->cost_price : (($product->cost_price ?? 0) * $conversionFactor))
                    : (float) ($product->cost_price ?? 0);

                $requiredBaseStock = $quantity * $conversionFactor;

                if ($product->stock < $requiredBaseStock) {
                    $baseUnit = $product->unit ?: 'Pcs';
                    if ($conversionFactor > 1) {
                        throw new Exception("Stok produk {$product->name} tidak mencukupi untuk {$quantity} {$unitName}. (Dibutuhkan: {$requiredBaseStock} {$baseUnit}, Tersedia: {$product->stock} {$baseUnit})");
                    }

                    throw new Exception("Stok produk {$product->name} tidak mencukupi. (Sisa: {$product->stock} {$baseUnit})");
                }

                // Calculate subtotal and profit for this item
                $itemSubtotal = $unitPrice * $quantity;
                $itemProfit = ($unitPrice - $unitCostPrice) * $quantity;
                $subtotal += $itemSubtotal;

                // Reduce base stock proportionally
                $product->stock -= $requiredBaseStock;
                $product->save();

                $saleDetailsData[] = [
                    'product_id' => $product->id,
                    'product_unit_id' => $productUnit?->id,
                    'unit_name' => $unitName,
                    'conversion_factor' => $conversionFactor,
                    'quantity' => $quantity,
                    'price' => $unitPrice,
                    'cost_price' => $unitCostPrice,
                    'subtotal' => $itemSubtotal,
                    'profit' => $itemProfit,
                ];
            }

            $totalAmount = $subtotal - $discount;
            if ($totalAmount < 0) {
                $totalAmount = 0;
            }

            $paidAmount = isset($data['paid_amount']) ? (float) $data['paid_amount'] : 0;
            $paymentMethod = $data['payment_method'] ?? 'Tunai';

            // If paid amount was not explicitly provided or is 0, default to totalAmount when Lunas
            if ($paidAmount <= 0 && ($data['payment_status'] ?? 'Lunas') === 'Lunas') {
                $paidAmount = $totalAmount;
            }

            $changeAmount = $paidAmount >= $totalAmount ? ($paidAmount - $totalAmount) : 0;

            // Generate unique invoice number: INV-YYYYMMDD-His-uniqid
            $invoiceNumber = 'INV-'.date('Ymd-His').'-'.strtoupper(substr(uniqid(), -4));

            $sale = Sale::create([
                'invoice_number' => $invoiceNumber,
                'customer_id' => ! empty($data['customer_id']) ? $data['customer_id'] : null,
                'user_id' => auth()->id(),
                'sale_date' => $data['sale_date'],
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
                'payment_status' => $data['payment_status'] ?? 'Lunas',
                'payment_method' => $paymentMethod,
            ]);

            // Save sale details
            foreach ($saleDetailsData as $detail) {
                $sale->saleDetails()->create($detail);
            }

            return $sale;
        });
    }
}
