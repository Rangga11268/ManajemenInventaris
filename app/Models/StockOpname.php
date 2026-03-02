<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockOpname extends Model
{
    use SoftDeletes;
    protected $fillable = ['user_id', 'tanggal', 'catatan', 'status', 'finalized_at'];

    protected $casts = [
        'tanggal'      => 'date',
        'finalized_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(StockOpnameItem::class);
    }

    public function isFinalized(): bool
    {
        return $this->status === 'finalized';
    }

    public function totalSelisih(): int
    {
        return $this->items->sum(fn($i) => abs($i->selisih));
    }

    public function itemsWithDifference(): int
    {
        return $this->items->filter(fn($i) => $i->selisih !== 0)->count();
    }
}
