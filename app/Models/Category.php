<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{

    protected $fillable = ['name','slug'];

    public static function generate_slug($name)
    {
        $slug = Str::slug($name);
        $base = $slug;
        $i = 1;

        while (self::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    public function products()
    {
        return $this->belongsToMany(Product::class)->withTimestamps();
    }
}
