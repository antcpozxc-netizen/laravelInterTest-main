<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'intern_id',
        'program_id',
        'start_date',
        'end_date',
        'internship_type',
        'resume_file',
        'portfolio_file',
        'status',
        'application_id',
        'submitted_at',
    ];

    /**
     * ใบสมัครนี้เป็นของ intern คนหนึ่ง
     */
    public function intern()
    {
        return $this->belongsTo(Intern::class);
    }

    /**
     * ใบสมัครนี้สมัครในโปรแกรมฝึกงานใด
     */
    public function program()
    {
        return $this->belongsTo(InternProgram::class, 'program_id');
    }

    public function tasks()
    {
        return $this->hasMany(ApplicationTask::class);
    }

    public function feedbackReports()
    {
        return $this->hasMany(FeedbackReport::class);
    }

    public function onboardingSchedules()
    {
        return $this->hasMany(OnboardingSchedule::class);
    }
}
