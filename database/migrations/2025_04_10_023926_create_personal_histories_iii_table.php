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
        Schema::create('personal_histories_iii', function (Blueprint $table) {
            $table->id();
            
            $table->boolean('anesthetics_allergy')->default(false);
            $table->boolean('penicillin_allergy')->default(false);
            $table->boolean('sulfonamides_allergy')->default(false);
            $table->boolean('sedatives_allergy')->default(false);
            $table->boolean('aspirin_allergy')->default(false);
            $table->boolean('others_allergy')->default(false);
            $table->boolean('excessive_bleeding')->default(false);
            $table->boolean('heart_failure')->default(false);
            $table->boolean('tuberculosis')->default(false);
            $table->boolean('heart_attack')->default(false);
            $table->boolean('asthma')->default(false);
            $table->boolean('covid_19')->default(false);
            $table->boolean('high_blood_pressure')->default(false);
            $table->boolean('arthritis')->default(false);
            $table->boolean('venereal_diseases')->default(false);
            $table->boolean('diabetes')->default(false);
            $table->boolean('heart_valves')->default(false);
            $table->boolean('thyroid_diseases')->default(false);
            $table->boolean('pacemaker')->default(false);
            $table->boolean('cancer')->default(false);
            $table->boolean('rheumatic_fever')->default(false);
            $table->boolean('adrenal_diseases')->default(false);
            $table->boolean('heart_murmur')->default(false);
            $table->boolean('radiotherapy')->default(false);
            $table->boolean('anemia')->default(false);
            $table->boolean('aids')->default(false);
            $table->boolean('hepatitis')->default(false);
            $table->boolean('chemotherapy')->default(false);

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
        Schema::dropIfExists('personal_histories_iii');
    }
};
