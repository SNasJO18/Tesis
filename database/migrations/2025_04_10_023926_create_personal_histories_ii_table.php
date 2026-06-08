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
        Schema::create('personal_histories_ii', function (Blueprint $table) {
            $table->id();
            $table->boolean('nosebleeds')->default(false);
            $table->boolean('severe_wounds')->default(false);
            $table->boolean('bleeding_long_time')->default(false);
            $table->boolean('last_two_years')->default(false);
            $table->boolean('hospitalized')->default(false);
            $table->boolean('under_medical_treatment')->default(false);
            $table->boolean('antibiotics')->default(false);
            $table->boolean('anticoagulants')->default(false);
            $table->boolean('antidepressants')->default(false);
            $table->boolean('steroids')->default(false);
            $table->boolean('aspirin')->default(false);
            $table->boolean('anticonvulsant')->default(false);
            $table->boolean('antiglycemic')->default(false);
            $table->boolean('bisphosphonates')->default(false);
            $table->boolean('others_medications')->default(false);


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
        Schema::dropIfExists('personal_histories_ii');
    }
};
