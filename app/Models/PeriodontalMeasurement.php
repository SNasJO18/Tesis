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
    ];

    protected $casts = [
        'ps' => 'decimal:2',
        'mg' => 'decimal:2',
        'nic' => 'decimal:2',
        'ea' => 'decimal:2',
    ];

    public function periodontogram()
    {
        return $this->belongsTo(Periodontogram::class);
    }
}
