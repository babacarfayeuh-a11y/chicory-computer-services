<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('utilisateurs', function (Blueprint $table) {
            $table->string('nom')->after('id')->default('');
            $table->string('prenom')->after('nom')->default('');
            $table->string('telephone', 40)->nullable()->after('email');
            $table->string('adresse')->nullable()->after('telephone');
            $table->string('google_id')->nullable()->unique()->after('adresse');
            $table->string('avatar')->nullable()->after('google_id');
            $table->string('role', 30)->default('user')->after('avatar');
            $table->boolean('is_blocked')->default(false)->after('role');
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
