<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Timesheet extends Model
{
    use HasFactory;

    protected $fillable = [
        'intern_id',
        'date',
        'check_in',
        'check_out',
        'work_type',
        'comment',
    ];

    /**
     * Timesheet นี้เป็นของ intern คนหนึ่ง
     */
    public function intern()
    {
        return $this->belongsTo(Intern::class);
    }
}
