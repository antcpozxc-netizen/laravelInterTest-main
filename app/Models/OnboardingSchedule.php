<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OnboardingSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'hr_account_id',
        'intern_id',
        'title',
        'description',
        'type',
        'venue',
        'start_datetime',
        'dress_code',
        'contact_person',
        'status',
        'is_confirmed',
        'confirmed_at',
    ];

    // ความสัมพันธ์กับ HR
    public function hrAccount()
    {
        return $this->belongsTo(HRAccount::class, 'hr_account_id');
    }

    // ความสัมพันธ์กับ application
    public function application()
    {
        return $this->belongsTo(Application::class, 'application_id');
    }

    public function agendas()
    {
        return $this->hasMany(OnboardingAgenda::class, 'schedule_id');
    }
}
