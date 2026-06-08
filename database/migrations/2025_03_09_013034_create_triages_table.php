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
        Schema::create('triages', function (Blueprint $table) {
            $table->id();
            $table->string('triage_history')->unique();
            $table->unsignedBigInteger('patient_id');

            //ANAMNESIS
            $table->string('reason_visit');
            $table->string('history_present');


            //EXAMEN CLINICO
            $table->enum('treatment', ['emergency', 'consecutive']); //tratamiento: emergencia o consecutivo

            $table->boolean('oral_pathology')->default(false); //patología oral
            $table->text('description_oral_pathology')->nullable();// Descripción de la patología oral

            $table->enum('periodontology', ['none', 'low_complexity', 'high_complexity']); //periodontología: ninguno, baja complejidad, alta complejidad
            $table->text('dx_periodontology')->nullable();// Diagnóstico de la periodontología

            $table->enum('oral_surgery', ['none', 'simple', 'complex', 'biopsy']); //cirugía oral: ninguno, simple, compleja, biopsia
             $table->text('observations_oral_surgery')->nullable();// Observaciones de la cirugía oral
            
            $table->enum('endodontic', ['none', 'single_root', 'multi_root', 'double_root']); //endodoncia: ninguno, monoradicular, multirradicular, birradicular
            $table->text('observations_endodontic')->nullable();// Observaciones de la endodoncia

            $table->enum('prosthetic_rehabilitation', ['none', 'total_bimaxillary', 'total_unimaxillary', 'removable_tooth_supported', 'tooth_supported', 'crown', 'fixed_abutment' ]); //rehabilitación protésica: ninguno, total bimaxilar, total unimaxilar, removible dentosoportada, dentosoportada, corona, puente fijo
            $table->text('observations_prosthetic_rehabilitation')->nullable();// Observaciones de la rehabilitación protésica

            $table->text('X_ray_request')->nullable();// Solicitud de radiografías

            

            $table->json('teeth_data')->nullable();
            $table->boolean('periapical')->default(false);
            $table->boolean('coronal')->default(false);
            $table->boolean('occlusal')->default(false);
            $table->boolean('extraoral')->default(false);
            $table->text('dx_odontogram')->nullable();// Diagnóstico del odontograma



            
            $table->unsignedBigInteger('student_user_id');
            $table->unsignedBigInteger('teacher_user_id');
            $table->boolean('teacher_seal')->default(false);
            
            $table->foreign('student_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('teacher_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('triages');
    }
};
