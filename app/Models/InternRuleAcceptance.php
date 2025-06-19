<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InternRuleAcceptance extends Model
{
    use HasFactory;

    protected $fillable = [
        'intern_id',
        'application_id',
        'accepted_intern_work',
        'accepted_other_regulations',
        'accepted_data_protection',
        'accepted_final_policy',
        'uploaded_id_card',
        'uploaded_bank_account',
        'submitted_at',
    ];

    public function intern()
    {
        return $this->belongsTo(Intern::class);
    }
}
