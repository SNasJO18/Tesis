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
        Schema::create('mandibular_disorders', function (Blueprint $table) {
            $table->id();
            $table->boolean('tmj_pain')->default(false);
            $table->boolean('facial_pain')->default(false);
            $table->boolean('limitation_of_opening')->default(false);
            $table->boolean('tmj_noises')->default(false);
            $table->boolean('mandibular_deviations')->default(false);
            $table->string('observations')->nullable();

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
        Schema::dropIfExists('mandibular_disorders');
    }
};
