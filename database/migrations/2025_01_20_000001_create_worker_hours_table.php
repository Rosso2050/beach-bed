<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('worker_hours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('worker_id')->constrained()->onDelete('cascade');
            $table->date('work_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->decimal('hours_worked', 5, 2)->default(0); // Total hours worked
            $table->decimal('hourly_rate', 8, 2)->nullable(); // Override hourly rate if needed
            $table->decimal('total_amount', 10, 2)->default(0); // Calculated amount for the day
            $table->enum('status', ['present', 'absent', 'partial'])->default('present');
            $table->text('notes')->nullable();
            $table->timestamps();

            // Ensure one record per worker per day
            $table->unique(['worker_id', 'work_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('worker_hours');
    }
};