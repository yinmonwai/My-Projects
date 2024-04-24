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
        Schema::create('partaners_company_details', function (Blueprint $table) {
            $table->id();
            $table->string('partaners_company_name');
            $table->longText('partaners_company_description');
            $table->string('ceo_image_path');
            $table->string('ceo_name');
            $table->longText('ceo_description');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partaners_company_details');
    }
};
