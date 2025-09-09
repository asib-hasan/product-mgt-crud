<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Support\Str;

class CategoryService
{
    public function createCategory(array $data): Category
    {
        if (empty($data['slug'])) {
            $data['slug'] = Category::generate_slug($data['name']);
        }

        return Category::create($data);
    }

    public function updateCategory(Category $category, array $data): Category
    {
        if (empty($data['slug'])) {
            $data['slug'] = Category::generate_slug($data['name']);
        }

        try {
            DB::transaction(function () use ($category, $data) {
                $category->update($data);
            });
            return $category;
        } catch (Exception $e) {
            \Log::error('Category Update Failed: ' . $e->getMessage());
            throw $e;
        }
    }

    public function deleteCategory(Category $category): bool
    {
        if ($category->products()->count() > 0) {
            return false;
        }
        try {
            DB::transaction(function () use ($category) {
                $category->delete();
            });
            return true;
        } catch (Exception $e) {
            \Log::error('Category Delete Failed: ' . $e->getMessage());
            return false;
        }
    }
}
