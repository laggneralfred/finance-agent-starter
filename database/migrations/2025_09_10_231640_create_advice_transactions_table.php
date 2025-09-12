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
        Schema::create('advice_transactions', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('action');
            $table->string('from_asset')->nullable();
            $table->string('to_asset')->nullable();
            $table->decimal('amount', 15, 2)->nullable();
            $table->string('time_horizon')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('advice_transactions');
    }
};
