<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parametres_site', function (Blueprint $table) {
            $table->id();
            $table->string('company_name')->default('Chicory Computer Services');
            $table->string('address')->default('En face Djolof Chicken Keur Massar');
            $table->string('city_country')->default('Keur Massar');
            $table->string('opening_hours')->default('Lundi - Samedi : 08h30 - 19h00');
            $table->string('phone_call', 40)->default('+221 77 000 00 00');
            $table->string('whatsapp_number', 40)->default('221770000000');
            $table->string('contact_email')->default('contact@chicory-computer-service.com');
            $table->string('tiktok_url')->default('https://www.tiktok.com/@chicorycomputerservice');
            $table->string('facebook_url')->default('https://www.facebook.com/chicorycomputerservice');
            $table->text('maps_embed_url')->nullable();
            $table->string('maps_directions_url')->default('https://maps.google.com/?q=Djolof+Chicken+Keur+Massar');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parametres_site');
    }
};
