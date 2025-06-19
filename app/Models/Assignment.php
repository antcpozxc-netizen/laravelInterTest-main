<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'intern_id',
        'hr_account_id',
        'title',
        'description',
        'due_date',
        'start_time',
        'end_time',
        'status',
        'approval',
        'file_path',
        'original_file_name',
        'comment',
    ];

    /**
     * งานนี้เป็นของ intern คนหนึ่ง
     */
    public function intern()
    {
        return $this->belongsTo(Intern::class);
    }

    /**
     * งานนี้ถูกมอบหมายโดย HR คนหนึ่ง
     */
    public function hr()
    {
        return $this->belongsTo(HRAccount::class, 'hr_account_id');
    }

    // public function comments()
    // {
    //     return $this->hasMany(AssignmentComment::class);
    // }

    // public function comments()
    // {
    //     return $this->hasMany(AssignmentComment::class)->whereNull('parent_id')->latest();
    // }

    public function comments()
    {
        return $this->hasMany(AssignmentComment::class)->whereNull('parent_id');
    }
}
