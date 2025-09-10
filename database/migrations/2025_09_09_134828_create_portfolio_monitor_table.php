<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('portfolio_monitors', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('ticker', 10);
            $table->decimal('shares', 18, 6)->nullable();
            $table->decimal('price', 18, 6)->nullable();
            $table->decimal('market_value', 18, 2)->nullable();
            $table->decimal('dividend_yield', 8, 6)->nullable();
            $table->decimal('annual_dividend', 18, 2)->nullable();
            $table->decimal('monthly_income', 18, 2)->nullable();
            $table->decimal('treasury_3m', 8, 6)->nullable();
            $table->decimal('treasury_10y', 8, 6)->nullable();
            $table->decimal('fed_funds', 8, 6)->nullable();
            $table->decimal('inflation', 8, 6)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_monitor');
    }
};
