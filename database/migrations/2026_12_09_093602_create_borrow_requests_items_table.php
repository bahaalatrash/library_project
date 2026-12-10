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
        Schema::create('borrow_request_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrow_request_id');
            $table->foreignId('book_id');
            $table->integer('quantity');
            // $table->decimal('book_price'); no need to store book price in borrow_requests_items table because we can get it from books table
            $table->date('return_date');
            //$table->date('returned_at');
            // $table->timestamp('reminder_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrow_requests_items');
    }
};
