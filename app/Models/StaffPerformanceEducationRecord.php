<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceEducationRecord extends Model
{
    protected $table = 'b0372_record';

    protected $fillable = ['student_code', 'course_name', 'session_on', 'class_note', 'reference_code', 'due_on'];

    protected $casts = ['session_on' => 'date', 'due_on' => 'date'];
}
