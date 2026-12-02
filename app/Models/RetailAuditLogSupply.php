<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailAuditLogSupply extends Model
{
    protected $table = 'b0065_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'preferred', 'min_order', 'contract_until', 'warehouse_name'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
