<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicSurveyCrew extends Model
{
    protected $table = 'b0320_crew';

    protected $fillable = ['phone_no', 'review_on', 'overtime_ok', 'badge_code', 'emergency_name', 'shift_name'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean'];
}
