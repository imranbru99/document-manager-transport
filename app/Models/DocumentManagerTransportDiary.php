<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerTransportDiary extends Model
{
    protected $table = 'b0468_diary';

    protected $fillable = ['entry_title', 'happened_on', 'location_name', 'closed_flag', 'next_step', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'closed_flag' => 'boolean'];
}
