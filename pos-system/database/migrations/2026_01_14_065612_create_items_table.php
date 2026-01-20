<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

   public function up(): void
{
    Schema::create('items', function (Blueprint $table) {
        $table->id(); // primary key
        $table->string('item_id')->unique(); // unique item id
        $table->string('item_name');
        $table->string('item_size');
        $table->integer('item_quantity');
        $table->tinyInteger('isActive')->default(0);
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
