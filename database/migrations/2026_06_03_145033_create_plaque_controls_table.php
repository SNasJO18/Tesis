<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plaque_controls', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('patient_id');
            $table->unsignedBigInteger('student_user_id');
            $table->unsignedBigInteger('teacher_user_id');
            $table->boolean('teacher_seal')->default(false);
            $table->integer('control_number');
            $table->date('control_date');
            $table->decimal('plaque_index', 5, 2)->nullable();
            $table->decimal('previous_plaque_index', 5, 2)->nullable();
            $table->text('observations')->nullable();
            $table->foreign('student_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('teacher_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plaque_controls');
    }
};
