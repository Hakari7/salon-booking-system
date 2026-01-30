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
        Schema::create('bookings', function (Blueprint $table) {
        $table->id('booking_id');
        $table->foreignId('employee_id')->constrained('employees', 'employee_id')->onDelete('cascade');
        $table->date('booking_date');
        $table->string('start_time', 100);
        $table->string('end_time', 100);
        $table->string('name', 50);
        $table->string('email', 50);
        $table->string('phone', 30);
        $table->integer('people')->default(1);
        $table->text('note')->nullable();
        $table->decimal('amount', 8, 2);
        $table->string('booking_source', 20)->default('website');
        $table->string('status', 50)->default('pending');

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
