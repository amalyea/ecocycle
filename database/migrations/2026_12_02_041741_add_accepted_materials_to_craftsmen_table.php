<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Materials a craftsman can work with (keys from config/ecocycle.php "materials").
    // Used to match damaged items to the right craftsman. Empty/null = accepts every material.
    public function up(): void
    {
        Schema::table('craftsmen', function (Blueprint $table) {
            $table->json('accepted_materials')->nullable()->after('specialty');
        });
    }

    public function down(): void
    {
        Schema::table('craftsmen', function (Blueprint $table) {
            $table->dropColumn('accepted_materials');
        });
    }
};