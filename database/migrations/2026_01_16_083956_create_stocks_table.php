<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

public function up(): void
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id(); // Stock table primary key (auto increment)
            $table->string('productId'); // Link to product
            $table->string('stockId')->unique(); // Unique stock ID
            $table->integer('quantity')->default(0);
            $table->decimal('buying_price', 10, 2)->nullable();
            $table->decimal('selling_price', 10, 2)->nullable();
            $table->decimal('discount_price', 10, 2)->nullable();
            $table->tinyInteger('isActive')->default(1);
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};




