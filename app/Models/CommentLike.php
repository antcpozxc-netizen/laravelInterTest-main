<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommentLike extends Model
{
    use HasFactory;

    protected $fillable = [
        'comment_id',
        'user_id',
        'user_type',
        'type',
    ];

    public function comment()
    {
        return $this->belongsTo(AssignmentComment::class, 'comment_id');
    }
}
