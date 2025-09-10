<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('portfolio_snapshots', function (Blueprint $table) {
            $table->id();
            $table->date('snapshot_date');
            $table->string('ticker', 10);
            $table->decimal('shares', 18, 6)->nullable();
            $table->decimal('cost_basis', 18, 6)->nullable();
            $table->decimal('price', 18, 6)->nullable();
            $table->decimal('market_value', 18, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_snapshots');
    }
};
