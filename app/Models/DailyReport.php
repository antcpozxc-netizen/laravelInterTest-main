<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'intern_id',
        'application_id',
        'title',
        'note',
        'report_time',
    ];

    public function intern()
    {
        return $this->belongsTo(Intern::class);
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function files()
    {
        return $this->hasMany(DailyReportFile::class, 'report_id');
    }
}
