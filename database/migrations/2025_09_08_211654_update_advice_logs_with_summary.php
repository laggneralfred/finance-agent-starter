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
        Schema::table('advice_logs', function (Blueprint $table) {
            $table->text('summary')->nullable();   // Final built summary string
            $table->json('acct')->nullable()->change();
            $table->json('positions')->nullable()->change();
            $table->json('cash')->nullable()->change();
            $table->json('goals')->nullable()->change();
            $table->json('suggestions')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('advice_logs', function (Blueprint $table) {
            //
        });
    }
};
