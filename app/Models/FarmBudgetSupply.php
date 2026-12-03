<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmBudgetSupply extends Model
{
    protected $table = 'b0511_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'pack_qty', 'min_order', 'contract_until', 'quality_ok'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
