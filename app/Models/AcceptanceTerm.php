<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcceptanceTerm extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_task_id',
        'email',
        'university',
        'first_name',
        'last_name',
        'position',
        'internship_period',
        'term_hybrid',
        'term_confidential',
        'term_rules',
        'term_self_learning',
    ];

    public function task()
    {
        return $this->belongsTo(ApplicationTask::class, 'application_task_id');
    }
}
