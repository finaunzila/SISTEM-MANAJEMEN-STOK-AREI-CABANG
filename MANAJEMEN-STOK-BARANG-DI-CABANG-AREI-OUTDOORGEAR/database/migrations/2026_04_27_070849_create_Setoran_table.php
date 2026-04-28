<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('Setoran', function (Blueprint $table) {
        $table->id();
        $table->string('invoice_number')->unique();
        $table->decimal('total_tagihan', 15, 2); 
        $table->decimal('total_bayar', 15, 2);  
        $table->decimal('sisa_hutang', 15, 2)->default(0); 
        $table->string('status_pembayaran')->default('pending'); 
        $table->string('snap_token')->nullable(); 
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setoran');
    }
};
