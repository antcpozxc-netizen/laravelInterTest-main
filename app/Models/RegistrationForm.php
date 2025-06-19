<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegistrationForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_task_id',
        'name',
        'email',
        'phone',
        'university',
        'qualification',
        'major',
        'gpa',
        'nickname',
        'address',
        'date_of_birth',
        'blood_type',
        'line_id',
        'strength',
        'weakness',
        'opportunity',
        'threat',
        'resume_file',
        'position',
        'pc_own',
        'internship_period',
        'reason',
        'source',
        'internship_type',
    ];
}
