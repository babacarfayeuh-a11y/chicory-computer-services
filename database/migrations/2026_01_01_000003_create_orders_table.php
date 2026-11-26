<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 40)->unique();
            $table->foreignId('user_id')->constrained('utilisateurs')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('produits')->nullOnDelete();
            $table->string('product_name');
            $table->text('product_info');
            $table->decimal('unit_price', 12, 2);
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('total_price', 12, 2);
            $table->string('customer_name');
            $table->string('customer_phone', 40);
            $table->string('delivery_mode', 30);
            $table->string('delivery_address')->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 30)->default('pending');
            $table->text('admin_note')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('utilisateurs')->nullOnDelete();
            $table->timestamp('handled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};
