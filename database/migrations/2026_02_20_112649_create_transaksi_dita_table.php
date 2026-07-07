<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksi_dita', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique();
            $table->enum('product_type', ['19L', '12.8L']);
            $table->integer('amount');
            $table->string('status')->default('pending');
            $table->boolean('processed_by_esp')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            
            // Tambahan index untuk mempercepat pencarian
            $table->index(['status', 'processed_by_esp']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi_dita');
    }
};