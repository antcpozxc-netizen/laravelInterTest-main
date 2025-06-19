<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supervisor extends Model
{
    use HasFactory;

    protected $fillable = [
        'hr_account_id',
        'intern_id',
        'first_name',
        'last_name',
        'email',
        'position',
        'team',
        'phone_number',
        'line_id',
        'password',
        'provider',
        'provider_id',
        'avatar_url', // ✅ ใช้อันนี้แทน profile_image
    ];

    /**
     * พี่เลี้ยงนี้เป็นของ intern คนหนึ่ง
     */
    public function intern()
    {
        return $this->belongsTo(Intern::class);
    }

    /**
     * พี่เลี้ยงนี้มาจาก HR คนหนึ่ง
     */
    public function hrAccount()
    {
        return $this->belongsTo(HrAccount::class);
    }

    /**
     * รวมชื่อเต็มของพี่เลี้ยง (ใช้ใน view ได้)
     */
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}
