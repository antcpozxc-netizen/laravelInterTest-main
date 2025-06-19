<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillTest extends Model
{
    use HasFactory;

    protected $fillable = [
        'hr_account_id',
        'program_id',
        'test_name',
        'description',
    ];

    public function hrAccount()
    {
        return $this->belongsTo(HrAccount::class);
    }

    public function internProgram()
    {
        return $this->belongsTo(InternProgram::class, 'program_id');
    }
}
