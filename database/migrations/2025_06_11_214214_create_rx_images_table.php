<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rx_images', function (Blueprint $table) {
            $table->id();
            $table->string('rx_images_history')->unique();
            $table->unsignedBigInteger('patient_id');
            $table->json('teeth_data')->nullable();
            $table->boolean('periapical')->default(false);
            $table->boolean('coronal')->default(false);
            $table->boolean('occlusal')->default(false);
            $table->boolean('extraoral')->default(false);
            $table->string('rx_panoramic')->nullable();
            $table->string('rx_periapical')->nullable();
            $table->text('interpretation')->nullable();
            $table->text('interpretation_special')->nullable();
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

    public function down(): void
    {
        Schema::dropIfExists('rx_images');
    }
};