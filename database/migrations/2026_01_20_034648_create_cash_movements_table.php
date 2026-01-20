<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Link to cashier (user)
            $table->enum('type', ['in', 'out']); // 'in' for cash in, 'out' for cash out
            $table->decimal('amount', 10, 2); // Amount of cash moved
            $table->string('description')->nullable(); // Optional note (e.g., "Shift start" or "End of day")
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_movements');
    }
};
