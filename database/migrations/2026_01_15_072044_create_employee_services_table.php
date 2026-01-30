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
        if(!Schema::hasTable('employee_service')){
            Schema::create('employee_service', function (Blueprint $table) {
        $table->id('employee_service_id'); // Primary Key

        // Foreign Key linking to Services
        $table->foreignId('service_id')->constrained('services', 'service_id')->onDelete('cascade');

        // Foreign Key linking to Employees
        $table->foreignId('employee_id')->constrained('employees', 'employee_id')->onDelete('cascade');

        $table->timestamps();
    });
        }

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_services');
    }
};
