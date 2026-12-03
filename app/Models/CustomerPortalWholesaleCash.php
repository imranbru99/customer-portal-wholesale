<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPortalWholesaleCash extends Model
{
    protected $table = 'b0797_cash';

    protected $fillable = ['currency_code', 'approved_flag', 'issued_on', 'net_amount', 'money_state', 'receipt_sent'];

    protected $casts = ['approved_flag' => 'boolean', 'issued_on' => 'date', 'net_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
