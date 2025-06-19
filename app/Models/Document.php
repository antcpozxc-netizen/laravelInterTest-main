<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'intern_id',
        'type',
        'file_url',
        'uploaded_at',
    ];

    /**
     * เอกสารนี้เป็นของ intern คนหนึ่ง
     */
    public function intern()
    {
        return $this->belongsTo(Intern::class);
    }
}
