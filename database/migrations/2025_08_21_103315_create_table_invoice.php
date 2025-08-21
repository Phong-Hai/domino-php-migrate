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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->string('invoices_name'); // VARCHAR for invoice name
            $table->string('username'); // VARCHAR for username
            $table->string('product'); // VARCHAR for product name (consider foreign key if referencing products)
            $table->integer('qty'); // Integer for quantity
            $table->decimal('price', 8, 2); // Decimal for price
            $table->decimal('total', 8, 2); // Decimal for total
            $table->date('date'); // DATE for checkout date
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
