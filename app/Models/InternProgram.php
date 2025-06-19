<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'hr_account_id',
        'title',
        'description',
        'location',
        'open_date',
        'close_date',
        'total_positions',
        'category',
        'status',
    ];

    /**
     * ความสัมพันธ์กับ HR ผู้สร้างโปรแกรม
     */
    public function hrAccount()
    {
        return $this->belongsTo(HrAccount::class);
    }

    /**
     * โปรแกรมฝึกงานนี้มีหลายใบสมัคร
     */
    public function applications()
    {
        return $this->hasMany(Application::class, 'program_id');
    }

    public function skillTests()
    {
        return $this->hasMany(SkillTest::class, 'program_id');
    }
}
