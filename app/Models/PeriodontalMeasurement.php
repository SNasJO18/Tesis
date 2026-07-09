<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeriodontalMeasurement extends Model
{
    use HasFactory;

    protected $fillable = [
        'periodontogram_id',
        'tooth_number',
        'ps',
        'mg',
        'nic',
        'ea',
        'implant_type',
        'abscess',
        'fistula',
        'sites_data',
    ];

    protected $casts = [
        'ps' => 'decimal:2',
        'mg' => 'decimal:2',
        'nic' => 'decimal:2',
        'ea' => 'decimal:2',
        'implant_type' => 'integer',
        'abscess' => 'boolean',
        'fistula' => 'boolean',
        'sites_data' => 'array',
    ];

    public function periodontogram()
    {
        return $this->belongsTo(Periodontogram::class);
    }
}
