<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StoreOrder extends Model
{
    protected $fillable = [
        'customer_id',
        'plan_id',
        'store_name',
        'store_slug',
        'status',
        'delivery_url',
        'delivery_notes',
        'delivered_at',
        'setup_fee_amount',
        'setup_fee_currency',
        'maintenance_months_prepay',
        'maintenance_discount_percent',
        'maintenance_monthly_amount',
        'maintenance_currency',
        'notes',
    ];

    protected $casts = [
        'delivered_at' => 'datetime',
        'setup_fee_amount' => 'integer',
        'maintenance_months_prepay' => 'integer',
        'maintenance_discount_percent' => 'integer',
        'maintenance_monthly_amount' => 'integer',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(StoreOrderEvent::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'store_order_id');
    }
}
