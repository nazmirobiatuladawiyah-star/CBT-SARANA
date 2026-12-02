<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Mewakili kategori produk yang dapat menaungi banyak produk.
 */
#[Fillable(['category_name', 'image', 'description'])]

class Category extends Model
{
    /**
     * Mengambil semua produk yang menunjuk kategori ini melalui category_id.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
