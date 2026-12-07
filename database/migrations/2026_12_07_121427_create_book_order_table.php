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
            // إذا انحذف الطلب بتنحذف سطوره
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            // ما بينحذف كتاب موجود ضمن طلب
            $table->foreignId('book_id')->constrained('books')->restrictOnDelete();
            $table->date('return_date');                  // موعد الإرجاع المطلوب
            $table->timestamp('returned_at')->nullable(); // ايمت رجع فعلياً
            $table->timestamps();

            $table->unique(['order_id', 'book_id']); // ما يتكرر الكتاب بنفس الطلب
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
