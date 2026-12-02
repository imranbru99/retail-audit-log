<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailAuditLogDiary extends Model
{
    protected $table = 'b0065_diary';

    protected $fillable = ['entry_title', 'owner_name', 'location_name', 'follow_up_on', 'witness_name', 'public_flag'];

    protected $casts = ['follow_up_on' => 'date', 'public_flag' => 'boolean'];
}
