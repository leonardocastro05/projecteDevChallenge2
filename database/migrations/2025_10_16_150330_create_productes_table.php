<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productes', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('icona')->default('📦');
            $table->boolean('completat')->default(false);
            $table->json('etiquetes')->nullable();
            $table->foreignId('categoria_id')->constrained('categories')->onDelete('cascade');
            $table->foreignId('llista_compra_id')->constrained('llista_compra')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productes');
    }
};
