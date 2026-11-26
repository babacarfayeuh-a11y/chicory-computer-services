<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $table = 'commandes';

    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_COMPLETED = 'completed';

    public const DELIVERY_HOME = 'livraison';
    public const DELIVERY_PICKUP = 'sur_place';

    protected $fillable = [
        'reference',
        'user_id',
        'product_id',
        'product_name',
        'product_info',
        'unit_price',
        'quantity',
        'total_price',
        'customer_name',
        'customer_phone',
        'delivery_mode',
        'delivery_address',
        'notes',
        'status',
        'admin_note',
        'handled_by',
        'handled_at',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'total_price' => 'decimal:2',
            'quantity' => 'integer',
            'handled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_CONFIRMED => 'Confirmée',
            self::STATUS_REJECTED => 'Refusée',
            self::STATUS_COMPLETED => 'Livrée / Clôturée',
            default => 'En attente',
        };
    }

    public function getDeliveryLabelAttribute(): string
    {
        return $this->delivery_mode === self::DELIVERY_HOME
            ? 'Livraison à domicile'
            : 'Récupération sur place';
    }
}
