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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_category_id')->constrained()->onDelete('cascade');
            $table->text('sub_category');
            $table->decimal('price',15,3);
            $table->text('title');
            $table->string('address');
            $table->text('description');
            $table->decimal('area');
            $table->string('payment',20);
            $table->string('contact_status',20);
            $table->string('safety',20);
            $table->bigInteger('bedrooms');
            $table->bigInteger('bathrooms');
            $table->bigInteger('floor');
            $table->bigInteger('parking');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
