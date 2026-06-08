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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('dni')->unique();
            $table->string('medical_history')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->integer('age');
            $table->enum('gender', ['male', 'female']);
            $table->string('place_of_birth');
            $table->date('birthdate');
            $table->string('address');
            $table->string('phone');
            $table->string('job')->nullable();
            $table->string('email')->nullable();
            $table->unsignedBigInteger('student_user_id'); //asignar paciente a este usuario con role estudiante   
            $table->foreign('student_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->unsignedBigInteger('teacher_user_id'); //asignar paciente a este usuario con role profesor... es el profesor que evaluara al estudiante   
            $table->foreign('teacher_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->boolean('teacher_seal')->default(false); //firma del profesor que evalua si el estudiante esta ha evaluado bien o no al paciente
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};