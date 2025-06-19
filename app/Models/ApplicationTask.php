<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationTask extends Model
{
    use HasFactory;

    protected $fillable = ['application_id', 'task_name', 'status', 'due_date'];

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function acceptanceTerm()
    {
        return $this->hasOne(AcceptanceTerm::class);
    }
}
