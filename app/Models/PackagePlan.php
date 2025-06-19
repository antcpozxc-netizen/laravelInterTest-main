<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackagePlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'hr_account_id',
        'plan_type',
        'price',
        'duration_months',
        'start_date',
        'end_date',
        'status',
    ];

    /**
     * แพ็กเกจนี้เป็นของ HR คนหนึ่ง
     */
    public function hrAccount()
    {
        return $this->belongsTo(HrAccount::class);
    }
}
