<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignmentComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'assignment_id',
        'user_id',
        'user_type', // 'intern' หรือ 'hr'
        'comment',
        'parent_id',
    ];


    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    public function parent()
    {
        return $this->belongsTo(AssignmentComment::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(AssignmentComment::class, 'parent_id');
    }

    public function user()
    {
        return $this->morphTo('user', 'user_type', 'user_id');
    }

    public function likesRelation()
    {
        return $this->hasMany(CommentLike::class, 'comment_id');
    }

    public function getLikesAttribute()
    {
        return $this->likesRelation->where('type', 'like')->count();
    }

    public function getDislikesAttribute()
    {
        return $this->likesRelation->where('type', 'dislike')->count();
    }
}
