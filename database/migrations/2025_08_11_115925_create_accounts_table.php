<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // e.g., 1100, 1300
            $table->string('name'); // e.g., Cash in Hand
            $table->enum('type', ['asset','liability','equity','revenue','expense']);
            $table->enum('normal_balance', ['debit', 'credit']);
            $table->decimal('opening_balance', 15, 2)->default(0);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('accounts');
    }
};
