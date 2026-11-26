<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journal_actions_admins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->nullable()->constrained('utilisateurs')->nullOnDelete();
            $table->string('action', 80);
            $table->string('target_type', 60)->nullable();
            $table->unsignedBigInteger('target_id')->nullable();
            $table->text('response_message')->nullable();
            $table->text('details')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_actions_admins');
    }
};
