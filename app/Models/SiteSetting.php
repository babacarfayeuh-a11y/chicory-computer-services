<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $table = 'parametres_site';

    protected $fillable = [
        'company_name',
        'address',
        'city_country',
        'opening_hours',
        'phone_call',
        'whatsapp_number',
        'contact_email',
        'tiktok_url',
        'facebook_url',
        'maps_embed_url',
        'maps_directions_url',
    ];

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'company_name' => 'Chicory Computer Services',
            'address' => 'En face Djolof Chicken Keur Massar',
            'city_country' => 'Keur Massar',
            'opening_hours' => 'Lundi - Samedi : 08h30 - 19h00',
            'phone_call' => '+221 77 000 00 00',
            'whatsapp_number' => '221770000000',
            'contact_email' => 'contact@chicory-computer-service.com',
            'tiktok_url' => 'https://www.tiktok.com/@papafaye025',
            'facebook_url' => 'https://www.facebook.com/chicorycomputerservice',
            'maps_embed_url' => 'https://www.google.com/maps?q=Djolof+Chicken+Keur+Massar&output=embed',
            'maps_directions_url' => 'https://maps.google.com/?q=Djolof+Chicken+Keur+Massar',
        ]);
    }

    public function getTiktokUrlAttribute(?string $value): ?string
    {
        return $this->normalizeExternalUrl($value);
    }

    public function getFacebookUrlAttribute(?string $value): ?string
    {
        return $this->normalizeExternalUrl($value);
    }

    public function getMapsDirectionsUrlAttribute(?string $value): ?string
    {
        return $this->normalizeExternalUrl($value);
    }

    private function normalizeExternalUrl(?string $value): ?string
    {
        $url = trim((string) $value);
        if ($url === '' || $url === '#') {
            return $value;
        }

        if (! preg_match('#^https?://#i', $url)) {
            return 'https://' . ltrim($url, '/');
        }

        return $url;
    }
}
