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
     Schema::create('book_order', function (Blueprint $table) {
    $table->id();
    $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
    $table->foreignId('book_id')->constrained('books')->restrictOnDelete();
    $table->unsignedInteger('quantity')->default(1);
    $table->date('return_date');
    $table->timestamp('returned_at')->nullable();
    $table->timestamps();

    $table->unique(['order_id', 'book_id']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_order');
    }
};
