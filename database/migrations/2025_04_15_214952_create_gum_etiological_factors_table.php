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
        Schema::create('gum_etiological_factors', function (Blueprint $table) {
            $table->id();

            //gum
            $table->string('color_alteration')->nullable();
            $table->string('consistency')->nullable();
            $table->string('size')->nullable();
            $table->string('appearance')->nullable();
            $table->string('bleeding')->nullable();
            $table->string('exudate')->nullable();
            $table->string('pathological_pockets')->nullable();
   
            //etiological_factors
            $table->string('habits')->nullable();
            $table->string('plaque')->nullable();
            $table->string('calculus')->nullable();
            $table->string('sialometry')->nullable();
            $table->string('defective_restorations')->nullable();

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
        Schema::dropIfExists('gum_etiological_factors');
    }
};
