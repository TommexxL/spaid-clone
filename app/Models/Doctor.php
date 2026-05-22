<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    /** @use HasFactory<\Database\Factories\DoctorFactory> */
    use HasFactory;

    public const SICKNESSES = ['adhd', 'autism', 'anxiety'];

    protected $fillable = [
        'user_id',
        'bio',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function patients(): BelongsToMany
    {
        return $this->belongsToMany(Patient::class, 'appointments')
            ->withPivot(['available_timeslot_id', 'status'])
            ->withTimestamps();
    }

    public function availableTimeslots(): HasMany
    {
        return $this->hasMany(AvailableTimeslot::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function sicknesses(): HasMany
    {
        return $this->hasMany(DoctorSickness::class);
    }

    public function scopeTreats($query, string $sickness)
    {
        return $query->whereHas('sicknesses', fn ($query) => $query->where('sickness', $sickness));
    }
}
