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
        Schema::create('error_logs', function (Blueprint $table) {
            $table->id();
            $table->string('level')->index();          // e.g. error, warning, critical
            $table->string('message');                 // short error message
            $table->longText('trace')->nullable();     // stack trace or details
            $table->json('context')->nullable();       // extra context (request, payload, etc.)
            $table->unsignedBigInteger('user_id')->nullable()->index(); // optional, who triggered
            $table->string('url')->nullable();         // request URL if HTTP
            $table->string('ip_address')->nullable();  // requester IP
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('error_logs');
    }
};
