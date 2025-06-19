<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AllowanceReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'intern_id',
        'application_id',
        'date',
        'work_type',
        'check_in',
        'check_out',
        'daily_amount',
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
