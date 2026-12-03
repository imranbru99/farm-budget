<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmBudgetDiary extends Model
{
    protected $table = 'b0511_diary';

    protected $fillable = ['entry_title', 'happened_at', 'location_name', 'entry_body', 'attachment_ref', 'public_flag'];

    protected $casts = ['happened_at' => 'datetime', 'public_flag' => 'boolean'];
}
