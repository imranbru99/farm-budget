<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmBudgetCrew extends Model
{
    protected $table = 'b0511_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hourly_rate', 'phone_no', 'emergency_name', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
