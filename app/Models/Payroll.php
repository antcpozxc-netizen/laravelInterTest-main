<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;

    protected $fillable = [
        'intern_id',
        'hr_account_id',
        'work_days_remote',
        'work_days_onsite',
        'total_amount',
        'payment_status',
        'payment_date',
    ];

    /**
     * Payroll นี้เป็นของ intern คนหนึ่ง
     */
    public function intern()
    {
        return $this->belongsTo(Intern::class);
    }

    /**
     * Payroll นี้จัดการโดย HR คนหนึ่ง
     */
    public function hrAccount()
    {
        return $this->belongsTo(HrAccount::class);
    }
}
