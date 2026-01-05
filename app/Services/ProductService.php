<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    public function getAllProducts()
    {
        return Product::query();
    }

    public function storeProduct(array $data)
    {
        $filteredData = collect($data)->only(['name', 'price', 'description', 'image'])->toArray();

        if (isset($data['image'])) {
            $filteredData['image'] = $data['image']->store('products', 'public');
        }

        return Product::create($filteredData);
    }

    public function updateProduct(Product $product, array $data)
    {
        $filteredData = collect($data)->only(['name', 'price', 'description', 'image'])->toArray();

        if (isset($data['image'])) {
            // Delete old image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $filteredData['image'] = $data['image']->store('products', 'public');
        }

        $product->update($filteredData);
        return $product;
    }

    public function deleteProduct(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        return $product->delete();
    }
}
