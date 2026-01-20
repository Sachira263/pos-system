<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

   public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('productId')->unique();
        $table->string('product_name')->unique();
        $table->integer('quantity')->default(0);
        $table->decimal('price', 10, 2)->nullable();
        $table->tinyInteger('isActive')->default(1);
        $table->timestamps();
    });
}



    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
