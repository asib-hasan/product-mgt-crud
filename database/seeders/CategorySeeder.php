<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $names = ['Electronics','Books','Accessories','Clothing','Home & Kitchen','Sports'];
        foreach ($names as $name) {
            Category::firstOrCreate(['slug' => \Illuminate\Support\Str::slug($name)], ['name' => $name]);
        }
    }
}
