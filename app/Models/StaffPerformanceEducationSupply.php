<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceEducationSupply extends Model
{
    protected $table = 'b0372_supply';

    protected $fillable = ['warehouse_name', 'supply_note', 'tax_number', 'currency_code', 'pack_qty', 'lead_days'];

    protected $casts = [];
}
