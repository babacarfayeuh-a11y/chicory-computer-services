<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            $table->longText('image_path')->nullable()->change();
        });

        Schema::table('reclamations_garantie', function (Blueprint $table) {
            $table->longText('invoice_photo_path')->change();
        });
    }

    public function down(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            $table->string('image_path')->nullable()->change();
        });

        Schema::table('reclamations_garantie', function (Blueprint $table) {
            $table->string('invoice_photo_path')->change();
        });
    }
};
