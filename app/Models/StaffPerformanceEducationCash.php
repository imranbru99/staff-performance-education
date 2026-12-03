<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceEducationCash extends Model
{
    protected $table = 'b0372_cash';

    protected $fillable = ['currency_code', 'late_fee', 'approved_flag', 'due_on', 'net_amount', 'money_state'];

    protected $casts = ['late_fee' => 'decimal:2', 'approved_flag' => 'boolean', 'due_on' => 'date', 'net_amount' => 'decimal:2'];
}
