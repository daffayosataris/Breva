<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category'); // Cth: Coffee, Non-Coffee, Snack
            $table->integer('price'); // Harga dasar global
            $table->string('image')->nullable(); // Path foto menu
            $table->boolean('is_active')->default(true); // Tersedia secara global atau ditarik
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};