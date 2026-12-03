<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmBudgetParty extends Model
{
    protected $table = 'b0511_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'handler_name', 'window_start', 'tax_amount'];

    protected $casts = ['credit_ok' => 'boolean', 'window_start' => 'datetime', 'tax_amount' => 'decimal:2'];
}
