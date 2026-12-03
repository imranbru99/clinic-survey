<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicSurveyDiary extends Model
{
    protected $table = 'b0320_diary';

    protected $fillable = ['attachment_ref', 'minutes_spent', 'next_step', 'happened_at', 'closed_flag', 'entry_body'];

    protected $casts = ['happened_at' => 'datetime', 'closed_flag' => 'boolean'];
}
