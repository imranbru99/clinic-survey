<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicSurveyRecord extends Model
{
    protected $table = 'b0320_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'due_on', 'priority_band', 'balance_due'];

    protected $casts = ['fee_amount' => 'decimal:2', 'due_on' => 'date', 'balance_due' => 'decimal:2'];
}
