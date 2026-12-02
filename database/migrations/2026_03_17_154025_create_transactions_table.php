<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no')->unique();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // ID Kasir
            $table->integer('total_amount'); // Total Belanja
            $table->integer('pay_amount'); // Uang yang dibayarkan
            $table->integer('return_amount'); // Kembalian
            $table->string('payment_method')->default('Cash'); // Cash, QRIS, Transfer
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};