<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // The new product the craftsman made from the damaged item (project guideline: product_name, product_photo_url).
    public function up(): void
    {
        Schema::table('upcycle_requests', function (Blueprint $table) {
            $table->string('product_name')->nullable()->after('notes');
            $table->string('product_photo_url')->nullable()->after('product_name');
        });
    }

    public function down(): void
    {
        Schema::table('upcycle_requests', function (Blueprint $table) {
            $table->dropColumn(['product_name', 'product_photo_url']);
        });
    }
};