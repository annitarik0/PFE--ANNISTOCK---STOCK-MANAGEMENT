<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    public const PENDING = 'pending';
    public const PROCESSING = 'processing';
    public const COMPLETED = 'completed';
    public const CANCELLED = 'cancelled';

    public const STATUSES = [self::PENDING, self::PROCESSING, self::COMPLETED, self::CANCELLED];

    /**
     * Allowed status changes. Completed and cancelled are final, so stock
     * can only ever be returned once (on the way into cancelled).
     */
    public const TRANSITIONS = [
        self::PENDING => [self::PROCESSING, self::CANCELLED],
        self::PROCESSING => [self::COMPLETED, self::CANCELLED],
        self::COMPLETED => [],
        self::CANCELLED => [],
    ];

    protected $fillable = ['user_id', 'name', 'total_amount', 'status', 'notes'];

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function calculateTotal(): float
    {
        return (float) $this->items->sum(fn ($item) => $item->quantity * $item->price);
    }

    public function canTransitionTo(string $status): bool
    {
        return in_array($status, self::TRANSITIONS[$this->status] ?? [], true);
    }

    /** @return list<string> */
    public function nextStatuses(): array
    {
        return self::TRANSITIONS[$this->status] ?? [];
    }

    /** True while the items are still reserved out of stock and may be returned. */
    public function holdsStock(): bool
    {
        return in_array($this->status, [self::PENDING, self::PROCESSING], true);
    }

    public function getDisplayName(): string
    {
        return filled($this->attributes['name'] ?? null)
            ? $this->attributes['name']
            : 'Order #' . $this->id;
    }
}
