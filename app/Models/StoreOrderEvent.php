<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoreOrderEvent extends Model
{
    protected $fillable = [
        'store_order_id',
        'type',
        'meta',
        'created_by_user_id',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function storeOrder(): BelongsTo
    {
        return $this->belongsTo(StoreOrder::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}