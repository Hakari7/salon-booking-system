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
        Schema::create('promotions', function (Blueprint $table) {
        $table->id('promotion_id'); // Primary Key

        $table->string('promo_name', 100);
        $table->string('promo_code')->unique();

        $table->string('discount_type', 30);
        $table->integer('discount_value');

        $table->date('start_date');
        $table->date('end_date');

        $table->string('status', 50)->default('active');

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
