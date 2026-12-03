<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmBudgetRecord extends Model
{
    protected $table = 'b0511_record';

    protected $fillable = ['budget_name', 'period_label', 'actual_amt', 'opened_on', 'channel_name', 'location_name'];

    protected $casts = ['actual_amt' => 'decimal:2', 'opened_on' => 'date'];
}
