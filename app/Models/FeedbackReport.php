<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeedbackReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'intern_id',
        'application_id',
        'feedback_type',
        'question_1',
        'question_2',
        'question_3',
        'status',
        'submitted_at',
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
