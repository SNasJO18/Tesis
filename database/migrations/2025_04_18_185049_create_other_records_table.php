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
        Schema::create('other_records', function (Blueprint $table) {
            $table->id();

            $table->string('presumptive_diagnosis')->nullable();
            $table->string('complementary_examinations')->nullable();
            $table->string('definitive_diagnosis')->nullable();
            $table->string('prognosis')->nullable();
            $table->string('treatment_plan')->nullable();
            $table->string('recommendations')->nullable();
            $table->string('conclusions')->nullable();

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
        Schema::dropIfExists('other_records');
    }
};
