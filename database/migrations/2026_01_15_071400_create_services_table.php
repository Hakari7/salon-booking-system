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
        Schema::create('services', function (Blueprint $table) {
        $table->id('service_id');
        $table->foreignId('category_id')->constrained('categories', 'category_id')->onDelete('cascade');
        $table->string('service_name', 100);
        $table->integer('price');
        $table->text('image')->nullable();
        $table->string('title', 150)->nullable();
        $table->integer('duration');
        $table->text('description')->nullable();

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
