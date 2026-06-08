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
        Schema::create('tissues', function (Blueprint $table) {
            $table->id();

         //soft_tissue (todos nullable)
    $table->string('face')->nullable();
    $table->string('neck')->nullable();
    $table->string('lymph_node')->nullable();
    $table->string('skin')->nullable();
    $table->string('facial_symmetry')->nullable();
    $table->string('lips')->nullable();
    $table->string('cheeks')->nullable();
    $table->string('tongue')->nullable();
    $table->string('palate')->nullable();
    $table->string('floor_mouth')->nullable();
    $table->string('oropharynx')->nullable();
    $table->string('gum')->nullable();
    $table->string('other_soft_tissue')->nullable();

    //hard_tissues (todos nullable)
    $table->string('fracture')->nullable();
    $table->string('calcified_ps')->nullable();
    $table->string('size_alteration')->nullable();
    $table->string('position')->nullable();
    $table->string('shape')->nullable();
    $table->string('number')->nullable();
    
            $table->unsignedBigInteger('patient_id');
            $table->timestamps();

            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tissues');
    }
};
