<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailAuditLogCrew extends Model
{
    protected $table = 'b0065_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hired_on', 'skill_name', 'badge_code', 'emergency_name'];

    protected $casts = ['hired_on' => 'date'];
}
