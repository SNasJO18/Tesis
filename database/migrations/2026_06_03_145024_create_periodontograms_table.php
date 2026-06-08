<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periodontograms', function (Blueprint $table) {
            $table->id();
            $table->string('pd_history')->unique();
            $table->unsignedBigInteger('patient_id');
            $table->string('classification_seibert')->nullable();
            $table->string('biotype_gingival')->nullable();
            $table->text('observations')->nullable();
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
        Schema::dropIfExists('periodontograms');
    }
};
