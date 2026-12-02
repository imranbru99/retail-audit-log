<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailAuditLogRecord extends Model
{
    protected $table = 'b0065_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'floor_note', 'quantity_count', 'approved_flag'];

    protected $casts = ['approved_flag' => 'boolean'];
}
