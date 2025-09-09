<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Exception;

class ProductService
{
    public function createProduct(array $data): Product
    {
        try {
            return DB::transaction(function () use ($data) {
                if (!empty($data['image'])) {
                    $data['image'] = $data['image']->store('products', 'public');
                }

                $product = Product::create($data);

                if (!empty($data['categories'])) {
                    $product->categories()->sync($data['categories']);
                }

                return $product;
            });
        } catch (Exception $e) {
            \Log::error('Product Create Failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function updateProduct(Product $product, array $data): Product
    {
        try {
            DB::transaction(function () use ($product, $data) {
                if (!empty($data['image'])) {
                    if ($product->image) {
                        Storage::disk('public')->delete($product->image);
                    }
                    $data['image'] = $data['image']->store('products', 'public');
                }

                $product->update($data);

                $product->categories()->sync($data['categories'] ?? []);
            });
            return $product;
        } catch (Exception $e) {
            \Log::error('Product Update Failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function deleteProduct(Product $product): bool
    {
        try {
            DB::transaction(function () use ($product) {
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }
                $product->categories()->detach();
                $product->delete();
            });
            return true;
        } catch (Exception $e) {
            \Log::error('Product Delete Failed: ' . $e->getMessage());
            return false;
        }
    }
}
