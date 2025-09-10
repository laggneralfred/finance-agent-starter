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
        Schema::create('advice_logs', function (Blueprint $table) {
            $table->id();
            // Inputs
          //  $table->text('portfolio_summary');   // the final text summary fed to AI
            $table->text('portfolio_summary')->nullable()->change();
            $table->json('acct')->nullable();    // Schwab account overview
            $table->json('positions')->nullable(); // Schwab positions
            $table->json('cash')->nullable();      // Schwab cash balance
            $table->json('goals')->nullable();     // User-entered goals

            // AI Output
            $table->json('suggestions');          // AI response (text/json/raw)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advice_logs');
    }
};
