<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('dental_surgery_id');

            // Evaluación 1
            $table->string('treatment_performed_1')->nullable();
            $table->date('date_1')->nullable();
            $table->string('unit_1')->nullable();
            $table->decimal('punctuality_1', 3, 2)->default(0);
            $table->decimal('biosafety_1', 3, 2)->default(0);
            $table->decimal('responsibility_1', 3, 2)->default(0);
            $table->decimal('theoretical_knowledge_1', 3, 2)->default(0);
            $table->decimal('instrumental_1', 3, 2)->default(0);
            $table->decimal('procedure_decisions_1', 3, 2)->default(0);
            $table->decimal('total_score_1', 5, 2)->default(0);
            $table->boolean('teacher_seal_1')->default(false);

            // Evaluación 2
            $table->string('treatment_performed_2')->nullable();
            $table->date('date_2')->nullable();
            $table->string('unit_2')->nullable();
            $table->decimal('punctuality_2', 3, 2)->default(0);
            $table->decimal('biosafety_2', 3, 2)->default(0);
            $table->decimal('responsibility_2', 3, 2)->default(0);
            $table->decimal('theoretical_knowledge_2', 3, 2)->default(0);
            $table->decimal('instrumental_2', 3, 2)->default(0);
            $table->decimal('procedure_decisions_2', 3, 2)->default(0);
            $table->decimal('total_score_2', 5, 2)->default(0);
            $table->boolean('teacher_seal_2')->default(false);

            // Evaluación 3
            $table->string('treatment_performed_3')->nullable();
            $table->date('date_3')->nullable();
            $table->string('unit_3')->nullable();
            $table->decimal('punctuality_3', 3, 2)->default(0);
            $table->decimal('biosafety_3', 3, 2)->default(0);
            $table->decimal('responsibility_3', 3, 2)->default(0);
            $table->decimal('theoretical_knowledge_3', 3, 2)->default(0);
            $table->decimal('instrumental_3', 3, 2)->default(0);
            $table->decimal('procedure_decisions_3', 3, 2)->default(0);
            $table->decimal('total_score_3', 5, 2)->default(0);
            $table->boolean('teacher_seal_3')->default(false);

            // Evaluación 4
            $table->string('treatment_performed_4')->nullable();
            $table->date('date_4')->nullable();
            $table->string('unit_4')->nullable();
            $table->decimal('punctuality_4', 3, 2)->default(0);
            $table->decimal('biosafety_4', 3, 2)->default(0);
            $table->decimal('responsibility_4', 3, 2)->default(0);
            $table->decimal('theoretical_knowledge_4', 3, 2)->default(0);
            $table->decimal('instrumental_4', 3, 2)->default(0);
            $table->decimal('procedure_decisions_4', 3, 2)->default(0);
            $table->decimal('total_score_4', 5, 2)->default(0);
            $table->boolean('teacher_seal_4')->default(false);

            // Evaluación 5
            $table->string('treatment_performed_5')->nullable();
            $table->date('date_5')->nullable();
            $table->string('unit_5')->nullable();
            $table->decimal('punctuality_5', 3, 2)->default(0);
            $table->decimal('biosafety_5', 3, 2)->default(0);
            $table->decimal('responsibility_5', 3, 2)->default(0);
            $table->decimal('theoretical_knowledge_5', 3, 2)->default(0);
            $table->decimal('instrumental_5', 3, 2)->default(0);
            $table->decimal('procedure_decisions_5', 3, 2)->default(0);
            $table->decimal('total_score_5', 5, 2)->default(0);
            $table->boolean('teacher_seal_5')->default(false);

            // Evaluación 6
            $table->string('treatment_performed_6')->nullable();
            $table->date('date_6')->nullable();
            $table->string('unit_6')->nullable();
            $table->decimal('punctuality_6', 3, 2)->default(0);
            $table->decimal('biosafety_6', 3, 2)->default(0);
            $table->decimal('responsibility_6', 3, 2)->default(0);
            $table->decimal('theoretical_knowledge_6', 3, 2)->default(0);
            $table->decimal('instrumental_6', 3, 2)->default(0);
            $table->decimal('procedure_decisions_6', 3, 2)->default(0);
            $table->decimal('total_score_6', 5, 2)->default(0);
            $table->boolean('teacher_seal_6')->default(false);

            // Evaluación 7
            $table->string('treatment_performed_7')->nullable();
            $table->date('date_7')->nullable();
            $table->string('unit_7')->nullable();
            $table->decimal('punctuality_7', 3, 2)->default(0);
            $table->decimal('biosafety_7', 3, 2)->default(0);
            $table->decimal('responsibility_7', 3, 2)->default(0);
            $table->decimal('theoretical_knowledge_7', 3, 2)->default(0);
            $table->decimal('instrumental_7', 3, 2)->default(0);
            $table->decimal('procedure_decisions_7', 3, 2)->default(0);
            $table->decimal('total_score_7', 5, 2)->default(0);
            $table->boolean('teacher_seal_7')->default(false);

            // Evaluación 8
            $table->string('treatment_performed_8')->nullable();
            $table->date('date_8')->nullable();
            $table->string('unit_8')->nullable();
            $table->decimal('punctuality_8', 3, 2)->default(0);
            $table->decimal('biosafety_8', 3, 2)->default(0);
            $table->decimal('responsibility_8', 3, 2)->default(0);
            $table->decimal('theoretical_knowledge_8', 3, 2)->default(0);
            $table->decimal('instrumental_8', 3, 2)->default(0);
            $table->decimal('procedure_decisions_8', 3, 2)->default(0);
            $table->decimal('total_score_8', 5, 2)->default(0);
            $table->boolean('teacher_seal_8')->default(false);

            // Evaluación 9
            $table->string('treatment_performed_9')->nullable();
            $table->date('date_9')->nullable();
            $table->string('unit_9')->nullable();
            $table->decimal('punctuality_9', 3, 2)->default(0);
            $table->decimal('biosafety_9', 3, 2)->default(0);
            $table->decimal('responsibility_9', 3, 2)->default(0);
            $table->decimal('theoretical_knowledge_9', 3, 2)->default(0);
            $table->decimal('instrumental_9', 3, 2)->default(0);
            $table->decimal('procedure_decisions_9', 3, 2)->default(0);
            $table->decimal('total_score_9', 5, 2)->default(0);
            $table->boolean('teacher_seal_9')->default(false);

            // Evaluación 10
            $table->string('treatment_performed_10')->nullable();
            $table->date('date_10')->nullable();
            $table->string('unit_10')->nullable();
            $table->decimal('punctuality_10', 3, 2)->default(0);
            $table->decimal('biosafety_10', 3, 2)->default(0);
            $table->decimal('responsibility_10', 3, 2)->default(0);
            $table->decimal('theoretical_knowledge_10', 3, 2)->default(0);
            $table->decimal('instrumental_10', 3, 2)->default(0);
            $table->decimal('procedure_decisions_10', 3, 2)->default(0);
            $table->decimal('total_score_10', 5, 2)->default(0);
            $table->boolean('teacher_seal_10')->default(false);
            
            $table->foreign('dental_surgery_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};