<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorSickness extends Model
{
    public $timestamps = false;

    protected $table = 'doctor_sickness';

    protected $fillable = [
        'doctor_id',
        'sickness',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }
}
