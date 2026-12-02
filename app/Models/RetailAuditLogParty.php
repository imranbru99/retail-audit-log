<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailAuditLogParty extends Model
{
    protected $table = 'b0065_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'last_visit_on', 'reference_code', 'approved_flag'];

    protected $casts = ['last_visit_on' => 'date', 'approved_flag' => 'boolean'];
}
