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
        Schema::create('personal_histories_iv', function (Blueprint $table) {
            $table->id();
            $table->boolean('blood_transfusion')->default(false);
            $table->boolean('hives')->default(false);
            $table->boolean('bruises')->default(false);
            $table->boolean('seizures')->default(false);
            $table->boolean('urinating_six_times_a_day')->default(false);
            $table->boolean('thirsty')->default(false);
            $table->boolean('chest_pain')->default(false);
            $table->boolean('swollen_ankles')->default(false);
            $table->boolean('weight_gain_five_kg')->default(false);
            $table->boolean('shortness_of_breath')->default(false);
            $table->boolean('special_diet')->default(false);
            $table->boolean('smokes')->default(false);

            $table->boolean('nail_biting')->default(false);
            $table->boolean('cheek_biting')->default(false);
            $table->boolean('digital_sucking')->default(false);
            $table->boolean('dental_hooks')->default(false);
            $table->boolean('mouth_breather')->default(false);
            $table->boolean('others_habits')->default(false);

            $table->boolean('pregnant')->default(false);
            $table->boolean('birth_control_pill')->default(false);
            $table->boolean('menstrual_irregularities')->default(false);
            $table->boolean('menopause')->default(false);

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
        Schema::dropIfExists('personal_histories_iv');
    }
};
