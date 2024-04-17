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
        Schema::create('clients_reviews', function (Blueprint $table) {
            $table->id();
            $table->string('client_name')->nullable();
            $table->string('client_company_name')->nullable();
            $table->string('client_image_path')->nullable();
            $table->string('client_positions')->nullable();
            $table->text('client_review')->nullable();
            $table->integer('client_ratings')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients_reviews');
    }
};
