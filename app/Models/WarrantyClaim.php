<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class WarrantyClaim extends Model
{
    use HasFactory;

    protected $table = 'reclamations_garantie';

    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'reference',
        'user_id',
        'machine_brand',
        'processor',
        'ram',
        'storage_disk',
        'sale_date',
        'invoice_photo_path',
        'status',
        'admin_note',
        'handled_by',
        'handled_at',
    ];

    protected function casts(): array
    {
        return [
            'sale_date' => 'date',
            'handled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_CONFIRMED => 'Rendez-vous accepté',
            self::STATUS_REJECTED => 'Refusée',
            default => 'En attente',
        };
    }

    public function getInvoiceUrlAttribute(): string
    {
        if (Str::startsWith($this->invoice_photo_path, ['http://', 'https://', '/', 'data:'])) {
            return $this->invoice_photo_path;
        }

        return asset('storage/' . ltrim($this->invoice_photo_path, '/'));
    }
}
