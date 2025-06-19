<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offboard extends Model
{
    use HasFactory;

    protected $fillable = [
        'intern_id',
        'application_id',
        'video_testimonial',
        'privacy_policy_accept',
        'required_doc1_accept',
        'required_doc2_accept',
        'required_doc2_file',
        'internship_certification_file',
        'approval',
        'verify_allowances',
    ];

    // (optional) ความสัมพันธ์
    public function intern()
    {
        return $this->belongsTo(Intern::class);
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
