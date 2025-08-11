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
Schema::create('bills', function (Blueprint $table) {
    $table->id();
    $table->foreignId('customer_id')->constrained()->onDelete('cascade');
    $table->date('start_date');
    $table->date('end_date');
    // milk quantities
    $table->decimal('total_delivered_litres', 8, 2);
    $table->decimal('default_quantity', 8, 2); // daily default
    $table->integer('total_skipped')->default(0);
    $table->decimal('total_extra_litres', 8, 2)->default(0);
    $table->decimal('total_less_litres', 8, 2)->default(0);
    // billing
    $table->decimal('bill_amount', 10, 2);
    $table->decimal('previous_due', 10, 2)->default(0);
    $table->decimal('total_payable', 10, 2); // bill_amount + previous_due
    $table->enum('billing_type', ['monthly', 'weekly'])->default('monthly');
    $table->timestamps();
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};