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
        Schema::create('dental_surgeries', function (Blueprint $table) {
            $table->id();
            $table->string('surgeries_history')->unique();
            $table->unsignedBigInteger('patient_id');
            $table->json('teeth_data')->nullable();
            $table->text('observations')->nullable();
            $table->string('evaluation')->nullable();
            
            $table->unsignedBigInteger('student_user_id');
            $table->unsignedBigInteger('teacher_user_id');
            $table->boolean('teacher_seal')->default(false);
            
            $table->foreign('student_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('teacher_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dental_surgeries');
    }
};