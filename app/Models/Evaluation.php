<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'dental_surgery_id',
        
        // Evaluación 1
        'treatment_performed_1', 'date_1', 'unit_1',
        'punctuality_1', 'biosafety_1', 'responsibility_1',
        'theoretical_knowledge_1', 'instrumental_1', 'procedure_decisions_1',
        'total_score_1', 'teacher_seal_1',

        // Evaluación 2
        'treatment_performed_2', 'date_2', 'unit_2',
        'punctuality_2', 'biosafety_2', 'responsibility_2',
        'theoretical_knowledge_2', 'instrumental_2', 'procedure_decisions_2',
        'total_score_2', 'teacher_seal_2',

        // Evaluación 3
        'treatment_performed_3', 'date_3', 'unit_3',
        'punctuality_3', 'biosafety_3', 'responsibility_3',
        'theoretical_knowledge_3', 'instrumental_3', 'procedure_decisions_3',
        'total_score_3', 'teacher_seal_3',

        // Evaluación 4
        'treatment_performed_4', 'date_4', 'unit_4',
        'punctuality_4', 'biosafety_4', 'responsibility_4',
        'theoretical_knowledge_4', 'instrumental_4', 'procedure_decisions_4',
        'total_score_4', 'teacher_seal_4',

        // Evaluación 5
        'treatment_performed_5', 'date_5', 'unit_5',
        'punctuality_5', 'biosafety_5', 'responsibility_5',
        'theoretical_knowledge_5', 'instrumental_5', 'procedure_decisions_5',
        'total_score_5', 'teacher_seal_5',

        // Evaluación 6
        'treatment_performed_6', 'date_6', 'unit_6',
        'punctuality_6', 'biosafety_6', 'responsibility_6',
        'theoretical_knowledge_6', 'instrumental_6', 'procedure_decisions_6',
        'total_score_6', 'teacher_seal_6',

        // Evaluación 7
        'treatment_performed_7', 'date_7', 'unit_7',
        'punctuality_7', 'biosafety_7', 'responsibility_7',
        'theoretical_knowledge_7', 'instrumental_7', 'procedure_decisions_7',
        'total_score_7', 'teacher_seal_7',

        // Evaluación 8
        'treatment_performed_8', 'date_8', 'unit_8',
        'punctuality_8', 'biosafety_8', 'responsibility_8',
        'theoretical_knowledge_8', 'instrumental_8', 'procedure_decisions_8',
        'total_score_8', 'teacher_seal_8',

        // Evaluación 9
        'treatment_performed_9', 'date_9', 'unit_9',
        'punctuality_9', 'biosafety_9', 'responsibility_9',
        'theoretical_knowledge_9', 'instrumental_9', 'procedure_decisions_9',
        'total_score_9', 'teacher_seal_9',

        // Evaluación 10
        'treatment_performed_10', 'date_10', 'unit_10',
        'punctuality_10', 'biosafety_10', 'responsibility_10',
        'theoretical_knowledge_10', 'instrumental_10', 'procedure_decisions_10',
        'total_score_10', 'teacher_seal_10',
    ];

    protected $casts = [
        'date_1' => 'date',
        'date_2' => 'date',
        'date_3' => 'date',
        'date_4' => 'date',
        'date_5' => 'date',
        'date_6' => 'date',
        'date_7' => 'date',
        'date_8' => 'date',
        'date_9' => 'date',
        'date_10' => 'date',
        
        'punctuality_1' => 'decimal:2',
        'biosafety_1' => 'decimal:2',
        'responsibility_1' => 'decimal:2',
        'theoretical_knowledge_1' => 'decimal:2',
        'instrumental_1' => 'decimal:2',
        'procedure_decisions_1' => 'decimal:2',
        'total_score_1' => 'decimal:2',
        'teacher_seal_1' => 'boolean',

        'punctuality_2' => 'decimal:2',
        'biosafety_2' => 'decimal:2',
        'responsibility_2' => 'decimal:2',
        'theoretical_knowledge_2' => 'decimal:2',
        'instrumental_2' => 'decimal:2',
        'procedure_decisions_2' => 'decimal:2',
        'total_score_2' => 'decimal:2',
        'teacher_seal_2' => 'boolean',

        'punctuality_3' => 'decimal:2',
        'biosafety_3' => 'decimal:2',
        'responsibility_3' => 'decimal:2',
        'theoretical_knowledge_3' => 'decimal:2',
        'instrumental_3' => 'decimal:2',
        'procedure_decisions_3' => 'decimal:2',
        'total_score_3' => 'decimal:2',
        'teacher_seal_3' => 'boolean',

        'punctuality_4' => 'decimal:2',
        'biosafety_4' => 'decimal:2',
        'responsibility_4' => 'decimal:2',
        'theoretical_knowledge_4' => 'decimal:2',
        'instrumental_4' => 'decimal:2',
        'procedure_decisions_4' => 'decimal:2',
        'total_score_4' => 'decimal:2',
        'teacher_seal_4' => 'boolean',

        'punctuality_5' => 'decimal:2',
        'biosafety_5' => 'decimal:2',
        'responsibility_5' => 'decimal:2',
        'theoretical_knowledge_5' => 'decimal:2',
        'instrumental_5' => 'decimal:2',
        'procedure_decisions_5' => 'decimal:2',
        'total_score_5' => 'decimal:2',
        'teacher_seal_5' => 'boolean',

        'punctuality_6' => 'decimal:2',
        'biosafety_6' => 'decimal:2',
        'responsibility_6' => 'decimal:2',
        'theoretical_knowledge_6' => 'decimal:2',
        'instrumental_6' => 'decimal:2',
        'procedure_decisions_6' => 'decimal:2',
        'total_score_6' => 'decimal:2',
        'teacher_seal_6' => 'boolean',

        'punctuality_7' => 'decimal:2',
        'biosafety_7' => 'decimal:2',
        'responsibility_7' => 'decimal:2',
        'theoretical_knowledge_7' => 'decimal:2',
        'instrumental_7' => 'decimal:2',
        'procedure_decisions_7' => 'decimal:2',
        'total_score_7' => 'decimal:2',
        'teacher_seal_7' => 'boolean',

        'punctuality_8' => 'decimal:2',
        'biosafety_8' => 'decimal:2',
        'responsibility_8' => 'decimal:2',
        'theoretical_knowledge_8' => 'decimal:2',
        'instrumental_8' => 'decimal:2',
        'procedure_decisions_8' => 'decimal:2',
        'total_score_8' => 'decimal:2',
        'teacher_seal_8' => 'boolean',

        'punctuality_9' => 'decimal:2',
        'biosafety_9' => 'decimal:2',
        'responsibility_9' => 'decimal:2',
        'theoretical_knowledge_9' => 'decimal:2',
        'instrumental_9' => 'decimal:2',
        'procedure_decisions_9' => 'decimal:2',
        'total_score_9' => 'decimal:2',
        'teacher_seal_9' => 'boolean',

        'punctuality_10' => 'decimal:2',
        'biosafety_10' => 'decimal:2',
        'responsibility_10' => 'decimal:2',
        'theoretical_knowledge_10' => 'decimal:2',
        'instrumental_10' => 'decimal:2',
        'procedure_decisions_10' => 'decimal:2',
        'total_score_10' => 'decimal:2',
        'teacher_seal_10' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            // Calcular puntuaciones totales para cada evaluación
            for ($i = 1; $i <= 10; $i++) {
                $model->{"total_score_$i"} = 
                    ($model->{"punctuality_$i"} ?? 0) + 
                    ($model->{"biosafety_$i"} ?? 0) + 
                    ($model->{"responsibility_$i"} ?? 0) + 
                    ($model->{"theoretical_knowledge_$i"} ?? 0) + 
                    ($model->{"instrumental_$i"} ?? 0) + 
                    ($model->{"procedure_decisions_$i"} ?? 0);
            }
        });
    }

    public function dentalSurgery()
    {
        return $this->belongsTo(DentalSurgery::class);
    }

    public function getAllEvaluations()
    {
        $evaluations = [];
        for ($i = 1; $i <= 10; $i++) {
            if (!empty($this->{"treatment_performed_$i"})) {
                $evaluations[] = [
                    'number' => $i,
                    'treatment_performed' => $this->{"treatment_performed_$i"},
                    'date' => $this->{"date_$i"},
                    'unit' => $this->{"unit_$i"},
                    'punctuality' => $this->{"punctuality_$i"} ?? 0,
                    'biosafety' => $this->{"biosafety_$i"} ?? 0,
                    'responsibility' => $this->{"responsibility_$i"} ?? 0,
                    'theoretical_knowledge' => $this->{"theoretical_knowledge_$i"} ?? 0,
                    'instrumental' => $this->{"instrumental_$i"} ?? 0,
                    'procedure_decisions' => $this->{"procedure_decisions_$i"} ?? 0,
                    'total_score' => $this->{"total_score_$i"} ?? 0,
                    'teacher_seal' => $this->{"teacher_seal_$i"} ?? false,
                ];
            }
        }
        return $evaluations;
    }

    public function getEvaluationData($number)
    {
        return [
            'number' => $number,
            'treatment_performed' => $this->{"treatment_performed_$number"},
            'date' => $this->{"date_$number"},
            'unit' => $this->{"unit_$number"},
            'punctuality' => $this->{"punctuality_$number"} ?? 0,
            'biosafety' => $this->{"biosafety_$number"} ?? 0,
            'responsibility' => $this->{"responsibility_$number"} ?? 0,
            'theoretical_knowledge' => $this->{"theoretical_knowledge_$number"} ?? 0,
            'instrumental' => $this->{"instrumental_$number"} ?? 0,
            'procedure_decisions' => $this->{"procedure_decisions_$number"} ?? 0,
            'total_score' => $this->{"total_score_$number"} ?? 0,
            'teacher_seal' => $this->{"teacher_seal_$number"} ?? false,
        ];
    }

    public function getActiveEvaluationsCount()
    {
        $count = 0;
        for ($i = 1; $i <= 10; $i++) {
            if (!empty($this->{"treatment_performed_$i"})) {
                $count++;
            }
        }
        return $count;
    }

    public function getSealedEvaluationsCount()
    {
        $count = 0;
        for ($i = 1; $i <= 10; $i++) {
            if (!empty($this->{"treatment_performed_$i"}) && $this->{"teacher_seal_$i"}) {
                $count++;
            }
        }
        return $count;
    }
}