<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationTaskDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_task_id',
        'document_type',
        'file_path',
        'original_name',
        'file_type',
        'link_url',
        'status',
    ];

    // ความสัมพันธ์ (ถ้ามี)
    public function task()
    {
        return $this->belongsTo(ApplicationTask::class, 'application_task_id');
    }
}
