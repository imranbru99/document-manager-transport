<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerTransportRecord extends Model
{
    protected $table = 'b0468_record';

    protected $fillable = ['unit_code', 'plate_no', 'delivered', 'reference_code', 'money_amount', 'source_name'];

    protected $casts = ['delivered' => 'boolean', 'money_amount' => 'decimal:2'];
}
