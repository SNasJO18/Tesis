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
        Schema::create('occlusal_examinations', function (Blueprint $table) {
            $table->id();

            $table->string('midline')->nullable();
            $table->string('right_canine')->nullable();
            $table->string('left_canine')->nullable();
            $table->string('anterior_guidance')->nullable();
            $table->string('overjet_overbite')->nullable();
            $table->string('right_molar')->nullable();
            $table->string('left_molar')->nullable();
            $table->string('bite_type')->nullable();
            $table->string('profile')->nullable();
            $table->string('crowding')->nullable();
            $table->string('diastemas')->nullable();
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
        Schema::dropIfExists('occlusal_examinations');
    }
};
