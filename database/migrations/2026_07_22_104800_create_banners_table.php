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
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('main_image_url')->nullable();
            $table->string('main_link')->nullable();
            $table->string('sub_image_1_url')->nullable();
            $table->string('sub_link_1')->nullable();
            $table->string('sub_image_2_url')->nullable();
            $table->string('sub_link_2')->nullable();
            $table->string('sub_image_3_url')->nullable();
            $table->string('sub_link_3')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
