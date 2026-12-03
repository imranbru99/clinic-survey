<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicSurveyParty extends Model
{
    protected $table = 'b0320_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'next_visit', 'open_balance', 'due_on'];

    protected $casts = ['next_visit' => 'date', 'open_balance' => 'decimal:2', 'due_on' => 'date'];
}
