<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceEducationParty extends Model
{
    protected $table = 'b0372_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'active_student', 'phone_no', 'open_balance'];

    protected $casts = ['active_student' => 'boolean', 'open_balance' => 'decimal:2'];
}
