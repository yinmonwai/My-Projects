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
        Schema::create('our_services', function (Blueprint $table) {
            $table->id();
            $table->string('main_image_path')->nullable();
            $table->string('intro_image_path')->nullable();
            $table->longText('our_services_title')->nullable();
            $table->longText('our_services_description')->nullable();
            $table->string('title_1')->nullable();
            $table->longText('description_1')->nullable();
            $table->string('title_2')->nullable();
            $table->longText('description_2')->nullable();
            $table->string('title_3')->nullable();
            $table->longText('description_3')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('our_services');
    }
};
