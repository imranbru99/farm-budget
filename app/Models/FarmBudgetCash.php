<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmBudgetCash extends Model
{
    protected $table = 'b0511_cash';

    protected $fillable = ['money_title', 'payer_name', 'method_name', 'receipt_sent', 'late_fee', 'approved_flag'];

    protected $casts = ['receipt_sent' => 'boolean', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
