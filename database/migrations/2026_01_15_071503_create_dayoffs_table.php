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
        Schema::create('dayoffs', function (Blueprint $table) {
        $table->id('dayoff_id');
        $table->foreignId('employee_id')->constrained('employees', 'employee_id')->onDelete('cascade');
        $table->date('date');
        $table->integer('recurring')->default(0);
        $table->text('description')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dayoffs');
    }
};
