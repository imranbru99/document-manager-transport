<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentManagerTransportCash extends Model
{
    protected $table = 'b0468_cash';

    protected $fillable = ['money_title', 'payer_name', 'issued_on', 'paid_amount', 'receipt_sent', 'late_fee'];

    protected $casts = ['issued_on' => 'date', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
