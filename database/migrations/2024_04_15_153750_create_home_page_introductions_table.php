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
        Schema::create('home_page_introductions', function (Blueprint $table) {
            $table->id();
            $table->string('intro_main_image_path')->nullable();
            $table->string('intro_title')->nullable();
            $table->longText('intro_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_page_introductions');
    }
};
