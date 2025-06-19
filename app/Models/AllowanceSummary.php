<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AllowanceSummary extends Model
{
    use HasFactory;

    protected $fillable = [
        'intern_id',
        'application_id',
        'year',
        'month',
        'total_days',
        'total_wfo_days',
        'total_wfh_days',
        'total_wfo_amount',
        'total_wfh_amount',
        'total_pay',
        'saved_at',
    ];

    public function intern()
    {
        return $this->belongsTo(Intern::class);
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
