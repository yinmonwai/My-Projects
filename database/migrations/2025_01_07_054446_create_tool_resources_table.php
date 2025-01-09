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
        Schema::create('tool_resources', function (Blueprint $table) {
            $table->id();
            $table->string('main_image_path')->nullable();
            $table->string('title_1_image_path')->nullable();
            $table->string('title_1')->nullable();
            $table->longText('description_1')->nullable();
            $table->string('title_2_image_path')->nullable();
            $table->string('title_2')->nullable();
            $table->longText('description_2')->nullable();
            $table->string('title_3_image_path')->nullable();
            $table->string('title_3')->nullable();
            $table->longText('description_3')->nullable();
            $table->string('title_4_image_path')->nullable();
            $table->string('title_4')->nullable();
            $table->longText('description_4')->nullable();
            $table->string('title_5_image_path')->nullable();
            $table->string('title_5')->nullable();
            $table->longText('description_5')->nullable();
            $table->string('title_6_image_path')->nullable();
            $table->string('title_6')->nullable();
            $table->longText('description_6')->nullable();
            $table->string('title_7_image_path')->nullable();
            $table->string('title_7')->nullable();
            $table->longText('description_7')->nullable();
            $table->string('title_8_image_path')->nullable();
            $table->string('title_8')->nullable();
            $table->longText('description_8')->nullable();
            $table->string('title_9_image_path')->nullable();
            $table->string('title_9')->nullable();
            $table->longText('description_9')->nullable();
            $table->string('title_10_image_path')->nullable();
            $table->string('title_10')->nullable();
            $table->longText('description_10')->nullable();
            $table->string('title_11_image_path')->nullable();
            $table->string('title_11')->nullable();
            $table->longText('description_11')->nullable();
            $table->string('title_12_image_path')->nullable();
            $table->string('title_12')->nullable();
            $table->longText('description_12')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tool_resources');
    }
};
