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
        Schema::create('family_histories', function (Blueprint $table) {
            $table->id();

    $table->boolean('family_cardiovascular')->default(false);
    $table->boolean('family_hematologic')->default(false);
    $table->boolean('family_endocriner')->default(false);
    $table->boolean('family_tuberculosis')->default(false);
    $table->boolean('family_venereal')->default(false);
    $table->boolean('family_allergies')->default(false);
    $table->boolean('family_cancer')->default(false);
    $table->boolean('family_other')->default(false);
    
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
        Schema::dropIfExists('family_histories');
    }
};
