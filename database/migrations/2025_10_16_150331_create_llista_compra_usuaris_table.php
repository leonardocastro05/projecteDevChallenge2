<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('llista_compra_usuaris', function (Blueprint $table) {
            $table->id();
            $table->foreignId('llista_compra_id')->constrained('llista_compra')->onDelete('cascade');
            $table->foreignId('usuari_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['llista_compra_id', 'usuari_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('llista_compra_usuaris');
    }
};
