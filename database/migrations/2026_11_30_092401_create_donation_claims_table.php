<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Handover/logistics data for an item that goes to the donation path.
        // One item has at most one donation claim.
        Schema::create('donation_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('phone', 30)->nullable();
            $table->string('city', 100);
            $table->enum('method', ['dropoff', 'pickup']);
            $table->text('notes')->nullable();
            // pending_review: waiting for admin review of the AI result
            // pending: waiting for admin to arrange drop-off/pickup
            // scheduled: handover arranged
            // completed: received/verified -> only this status may create an impact log
            // cancelled: cancelled, or the admin moved the item to upcycle
            $table->enum('status', ['pending_review', 'pending', 'scheduled', 'completed', 'cancelled'])->default('pending');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_claims');
    }
};