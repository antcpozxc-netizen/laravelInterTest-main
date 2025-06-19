<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OnboardingAgenda extends Model
{
    use HasFactory;

    protected $fillable = [
        'schedule_id',
        'start_time',
        'end_time',
        'activity',
    ];

    /**
     * ความสัมพันธ์กับตาราง onboarding_schedules
     */
    public function schedule()
    {
        return $this->belongsTo(OnboardingSchedule::class, 'schedule_id');
    }
}
