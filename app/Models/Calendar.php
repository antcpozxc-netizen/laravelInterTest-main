<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Calendar extends Model
{
    use HasFactory;


    protected $fillable = [
        'date',
        'type',         // 'Holiday', 'Weekend', 'Internship Onboard', 'Internship Offboard'
        'description',
        'hr_account_id',
    ];

    public function hr()
    {
        return $this->belongsTo(HRAccount::class, 'hr_account_id');
    }

    public function interns()
    {
        return $this->belongsToMany(Intern::class, 'calendar_interns');
    }
}
