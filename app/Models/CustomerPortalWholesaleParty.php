<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPortalWholesaleParty extends Model
{
    protected $table = 'b0797_party';

    protected $fillable = ['account_name', 'contact_name', 'channel_name', 'quantity_count', 'money_amount', 'handler_name'];

    protected $casts = ['money_amount' => 'decimal:2'];
}
