<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HrAccount extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'subscription_type',
        'subscription_active'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function supervisors()
    {
        return $this->hasMany(Supervisor::class, 'hr_account_id');
    }

    public function onboardingSchedules()
    {
        return $this->hasMany(OnboardingSchedule::class);
    }

    public function skillTests()
    {
        return $this->hasMany(SkillTest::class);
    }
}
