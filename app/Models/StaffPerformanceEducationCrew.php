<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceEducationCrew extends Model
{
    protected $table = 'b0372_crew';

    protected $fillable = ['language_name', 'hourly_rate', 'hired_on', 'hours_week', 'overtime_ok', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
