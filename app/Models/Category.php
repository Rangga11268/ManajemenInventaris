<?php

namespace App\Models;

use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['nama_category', 'description'];

    public function stockTransactions(): HasMany
    {
        return $this->hasMany(StockTransaction::class);
    }


    public function product(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
