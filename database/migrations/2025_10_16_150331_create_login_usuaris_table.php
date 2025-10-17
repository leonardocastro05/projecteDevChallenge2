<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('login_usuaris', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('metode_login'); // 'email', 'google'
            $table->string('provider_id')->nullable(); // ID de Google
            $table->timestamps();

            $table->unique(['user_id', 'metode_login']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('login_usuaris');
    }
};
