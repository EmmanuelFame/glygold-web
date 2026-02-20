<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceReminderLog extends Model
{
    protected $fillable = [
        'subscription_id',
        'customer_id',
        'email',
        'days_before',
        'due_at',
        'sent_at',
        'channel',
        'status',
        'error',
    ];

    protected $casts = [
        'days_before' => 'integer',
        'due_at' => 'datetime',
        'sent_at' => 'datetime',
    ];

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
