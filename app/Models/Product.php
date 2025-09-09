<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Product extends Model
{
    protected $fillable = ['title','sku','description','price','image'];

    public function categories()
    {
        return $this->belongsToMany(Category::class)->withTimestamps();
    }
}
