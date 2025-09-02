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
        Schema::create('site_configs', function (Blueprint $table) {
            $table->id();
            $table->string('logo');
            $table->string('phone');
            $table->string('email');
            $table->text('location');
            $table->text('google_location');
            $table->string('social_instagram')->default('https://www.instagram.com');
            $table->string('social_facebook')->default('https://www.facebook.com');
            $table->string('social_linkedin')->default('https://www.linkedin.com');
            $table->string('social_x')->default('https://www.x.com');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_configs');
    }
};
