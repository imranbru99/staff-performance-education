<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffPerformanceEducationDiary extends Model
{
    protected $table = 'b0372_diary';

    protected $fillable = ['owner_name', 'entry_body', 'severity', 'witness_name', 'attachment_ref', 'diary_note'];

    protected $casts = [];
}
