<?php

namespace App\Models;

use App\Models\Category;
use App\Models\StockTransaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = ['nama_product', 'sku', 'description', 'price', 'quantity', 'category_id'];


    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }


    public function stockTransactions(): HasMany
    {
        return $this->hasMany(StockTransaction::class, 'foreign_key', 'local_key');
    }
}
