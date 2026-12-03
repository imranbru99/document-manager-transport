<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerTransportParty extends Model
{
    protected $table = 'b0468_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'owner_name', 'location_name', 'sequence_no'];

    protected $casts = ['credit_ok' => 'boolean'];
}
