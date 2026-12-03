<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicSurveyCash extends Model
{
    protected $table = 'b0320_cash';

    protected $fillable = ['reference_code', 'currency_code', 'issued_on', 'net_amount', 'method_name', 'money_state'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2'];
}
