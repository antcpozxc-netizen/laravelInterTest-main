<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
    use HasFactory;

    protected $fillable = [
        'intern_id',
        'hr_account_id',
        'leave_type',
        'date_from',
        'date_to',
        'time_start',
        'time_end',
        'reason',
        'duration_days',
        'status',
    ];

    /**
     * คำขอนี้เป็นของ intern คนหนึ่ง
     */
    public function intern()
    {
        return $this->belongsTo(Intern::class);
    }

    /**
     * คำขอนี้ถูกอนุมัติโดย HR คนหนึ่ง
     */
    public function hrAccount()
    {
        return $this->belongsTo(HrAccount::class);
    }
}
