<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailAuditLogCash extends Model
{
    protected $table = 'b0065_cash';

    protected $fillable = ['money_title', 'issued_on', 'net_amount', 'money_state', 'approved_flag', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
