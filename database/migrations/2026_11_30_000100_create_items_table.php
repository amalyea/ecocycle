<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->string('category');                       // tshirt | jeans | jacket (see config/impact.php)
            $table->string('material')->nullable();
            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->string('photo_url')->nullable();
            $table->string('ai_prediction')->nullable();
            $table->decimal('ai_confidence', 5, 2)->nullable();
            // status doubles as the chosen pathway: pending_review | donation | upcycle
            $table->enum('status', ['pending_review', 'donation', 'upcycle'])->default('pending_review');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
