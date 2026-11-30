<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $table = 'produits';

    protected $fillable = [
        'name',
        'slug',
        'category',
        'brand',
        'price',
        'stock',
        'short_description',
        'specifications',
        'warranty_months',
        'image_path',
        'is_featured',
        'is_active',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'warranty_months' => 'integer',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    
    public function getOrderSummaryAttribute(): string
    {
        $parts = [
            $this->name,
            $this->brand ? "Marque: {$this->brand}" : null,
            "Catégorie: {$this->category}",
            "Prix unitaire: " . number_format((float) $this->price, 0, ',', ' ') . " FCFA",
            "Garantie: {$this->warranty_months} mois",
            $this->specifications ? "Spécifications: {$this->specifications}" : null,
        ];

        return implode(' | ', array_filter($parts));
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image_path) {
            return asset('images/product-placeholder.svg');
        }

        if (Str::startsWith($this->image_path, ['http://', 'https://', '/', 'data:'])) {
            return $this->image_path;
        }

        return asset('storage/' . ltrim($this->image_path, '/'));
    }
}
