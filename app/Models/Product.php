<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Mewakili produk yang termasuk dalam sebuah kategori.
 */
#[Fillable([ 'category_id', 'product_name', 'image', 'price', 'stock', 'description' ])]
class Product extends Model
{
    /**
     * Menghubungkan produk ke kategori melalui foreign key category_id.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
