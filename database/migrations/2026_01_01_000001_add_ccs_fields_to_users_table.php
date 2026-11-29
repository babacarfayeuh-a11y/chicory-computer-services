<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('utilisateurs', function (Blueprint $table) {
            $table->string('nom')->default('');
            $table->string('prenom')->default('');
            $table->string('telephone', 40)->nullable();
            $table->string('adresse')->nullable();
            $table->string('google_id')->nullable()->unique();
            $table->string('avatar')->nullable();
            $table->string('role', 30)->default('user');
            $table->boolean('is_blocked')->default(false);
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('utilisateurs', function (Blueprint $table) {
            $table->dropColumn([
                'nom',
                'prenom',
                'telephone',
                'adresse',
                'google_id',
                'avatar',
                'role',
                'is_blocked',
            ]);
        });
    }
};
