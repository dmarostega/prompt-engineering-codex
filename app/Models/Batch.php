<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Batch extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_SOLD = 'sold';
    public const STATUS_DISCARDED = 'discarded';

    protected $fillable = [
        'store_id',
        'product_id',
        'quantity',
        'unit',
        'storage_location',
        'received_at',
        'expires_at',
        'status',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'received_at' => 'date',
        'expires_at' => 'date',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeCritical(Builder $query, int $alertDays = 7): Builder
    {
        return $query->active()->whereDate('expires_at', '<=', now()->addDays($alertDays));
    }

    protected function urgency(): Attribute
    {
        return Attribute::get(function (): string {
            if ($this->status !== self::STATUS_ACTIVE) {
                return $this->status;
            }

            $today = Carbon::today();
            $expiresAt = $this->expires_at instanceof Carbon
                ? $this->expires_at->copy()->startOfDay()
                : Carbon::parse($this->expires_at)->startOfDay();

            if ($expiresAt->isBefore($today)) {
                return 'expired';
            }

            if ($expiresAt->isSameDay($today)) {
                return 'today';
            }

            if ($expiresAt->diffInDays($today) <= ($this->store?->alert_days ?? 7)) {
                return 'warning';
            }

            return 'ok';
        });
    }
}
