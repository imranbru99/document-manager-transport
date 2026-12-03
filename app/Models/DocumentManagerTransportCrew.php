<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerTransportCrew extends Model
{
    protected $table = 'b0468_crew';

    protected $fillable = ['crew_name', 'role_title', 'hourly_rate', 'phone_no', 'skill_name', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
