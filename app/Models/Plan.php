<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'setup_fee_amount',
        'setup_fee_currency',
        'monthly_amount',
        'monthly_currency',
        'features_json',
        'highlights',
        'delivery_days',
        'features_included',
        'features_not_included',
        'theme_slots',
        'support_note',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'features_json' => 'array',
        'highlights' => 'array',
        'delivery_days' => 'integer',
        'features_included' => 'array',
        'features_not_included' => 'array',
        'theme_slots' => 'integer',
        'is_active' => 'boolean',
        'setup_fee_amount' => 'integer',
        'monthly_amount' => 'integer',
        'sort_order' => 'integer',
    ];

    public function storeOrders(): HasMany
    {
        return $this->hasMany(StoreOrder::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}
