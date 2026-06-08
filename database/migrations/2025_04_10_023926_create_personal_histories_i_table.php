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
        Schema::create('personal_histories_i', function (Blueprint $table) {
            $table->id();
            $table->boolean('nervous')->default(false);
            $table->boolean('oral_pain')->default(false);
            $table->boolean('tooth_pain')->default(false);
            $table->boolean('tooth_sensitivity')->default(false);
            $table->boolean('bleeding_gums')->default(false);
            $table->boolean('orthopedic_or_orthodontic')->default(false);
            $table->boolean('inflammation_or_ulcer')->default(false);
            $table->boolean('surgical_treatment_or_rx')->default(false);
            $table->boolean('difficulty_chewing')->default(false);
            $table->boolean('difficulty_opening_mouth')->default(false);
            $table->boolean('jaw_clicking')->default(false);
            $table->boolean('sinusitis')->default(false);

            $table->unsignedBigInteger('patient_id');    
            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_histories_i');
    }
};
