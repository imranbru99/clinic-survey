<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicSurveySupply extends Model
{
    protected $table = 'b0320_supply';

    protected $fillable = ['sku_code', 'lead_days', 'preferred', 'min_order', 'supply_note', 'tax_number'];

    protected $casts = ['preferred' => 'boolean'];
}
