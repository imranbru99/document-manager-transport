<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerTransportSupply extends Model
{
    protected $table = 'b0468_supply';

    protected $fillable = ['supplier_name', 'item_name', 'pack_qty', 'contact_name', 'min_order', 'currency_code'];

    protected $casts = [];
}
