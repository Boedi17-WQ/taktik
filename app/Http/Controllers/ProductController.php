<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'active');
        $query = Product::with(['category', 'units'])->latest();

        if ($status === 'archived') {
            $query->where('is_active', false);
        } elseif ($status === 'all') {
            // All products
        } else {
            // Default: Active products only
            $query->where('is_active', true);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'LIKE', '%'.$search.'%');
        }

        $activeCount = Product::where('is_active', true)->count();
        $archivedCount = Product::where('is_active', false)->count();
        $needsVerificationCount = Product::where('is_active', true)
            ->where('verification_status', 'PERLU_VERIFIKASI')
            ->count();

        $products = $query->paginate(15)->withQueryString();

        return view('pages.products.index', compact(
            'products',
            'status',
            'activeCount',
            'archivedCount',
            'needsVerificationCount'
        ));
    }

    public function create()
    {
        $categories = Category::all();

        return view('pages.products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        $validated = $request->validated();
        $unitsData = $validated['units'] ?? [];
        unset($validated['units']);

        $product = Product::create($validated);

        foreach ($unitsData as $unitItem) {
            if (! empty($unitItem['unit_name']) && ! empty($unitItem['conversion_factor'])) {
                $product->units()->create($unitItem);
            }
        }

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'units']);

        return view('pages.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $product->load('units');

        return view('pages.products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $unitsData = $data['units'] ?? null;
        unset($data['units']);

        // If user manually updates price/stock, we can mark verification_status as VERIFIED
        if ($request->has('verification_status')) {
            $data['verification_status'] = $request->input('verification_status');
        } else {
            $data['verification_status'] = 'VERIFIED';
        }

        $product->update($data);

        if ($unitsData !== null) {
            $keptIds = [];
            foreach ($unitsData as $unitItem) {
                if (! empty($unitItem['unit_name']) && ! empty($unitItem['conversion_factor'])) {
                    if (! empty($unitItem['id'])) {
                        $existing = $product->units()->find($unitItem['id']);
                        if ($existing) {
                            $existing->update($unitItem);
                            $keptIds[] = $existing->id;

                            continue;
                        }
                    }
                    $newUnit = $product->units()->create($unitItem);
                    $keptIds[] = $newUnit->id;
                }
            }
            $product->units()->whereNotIn('id', $keptIds)->delete();
        }

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui dan diverifikasi.');
    }

    public function destroy(Product $product)
    {
        // Safety: If product has historical sale records, archive instead of deleting!
        if ($product->saleDetails()->exists()) {
            $product->update([
                'is_active' => false,
                'description' => '[HISTORIS - DIARSIPKAN]: '.($product->description ?? ''),
            ]);

            return redirect()->route('products.index')->with('success', 'Produk memiliki riwayat transaksi sehingga diarsipkan secara aman tanpa merusak faktur.');
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
