<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class RxImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'rx_images_history',
        'patient_id',
        'teeth_data',
        'periapical',
        'coronal',
        'occlusal',
        'extraoral',
        'rx_panoramic',
        'rx_periapical',
        'interpretation',
        'interpretation_special',
        'evaluation',
        'student_user_id',
        'teacher_user_id',
        'teacher_seal'
    ];

    protected $casts = [
        'teeth_data' => 'json',
        'periapical' => 'boolean',
        'coronal' => 'boolean',
        'occlusal' => 'boolean',
        'extraoral' => 'boolean',
        'teacher_seal' => 'boolean'
    ];

    protected static function booted()
    {
        static::deleting(function ($rxImage) {
            // Eliminar las imágenes del almacenamiento
            if ($rxImage->rx_panoramic) {
                Storage::disk('public')->delete($rxImage->rx_panoramic);
            }
            if ($rxImage->rx_periapical) {
                Storage::disk('public')->delete($rxImage->rx_periapical);
            }
        });
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_user_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_user_id');
    }

    public function getPanoramicUrlAttribute()
    {
        return $this->rx_panoramic ? asset('storage/'.$this->rx_panoramic) : null;
    }

    public function getPeriapicalUrlAttribute()
    {
        return $this->rx_periapical ? asset('storage/'.$this->rx_periapical) : null;
    }
}