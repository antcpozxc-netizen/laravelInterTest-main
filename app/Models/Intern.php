<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Intern extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'password',
        'provider',
        'provider_id',
        'avatar_url',
        'application_id',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    // ✅ สำหรับ remember me
    protected $rememberTokenName = 'remember_token';


    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function hr()
    {
        return $this->hasOneThrough(
            HrAccount::class,
            InternProgram::class,
            'id',                  // Local key on intern_programs
            'id',                  // Local key on hr_accounts
            'program_id',          // Foreign key on applications table
            'hr_account_id'        // Foreign key on intern_programs
        )->via('applications');
    }

    public function leaves()
    {
        return $this->hasMany(Leave::class);
    }

    public function dailyReports()
    {
        return $this->hasMany(DailyReport::class);
    }
}
