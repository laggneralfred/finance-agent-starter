<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio_monitor', function (Blueprint $table) {
            $table->id();
            $table->string('ticker');
            $table->decimal('shares', 12, 2)->default(0);
            $table->decimal('cost_basis', 12, 2)->default(0);
            $table->decimal('price', 12, 2)->default(0);
            $table->decimal('market_value', 14, 2)->default(0);
            $table->decimal('dividend_yield', 6, 4)->default(0);   // e.g. 0.036 = 3.6%
            $table->decimal('monthly_income', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_monitor');
    }
};
