<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPortalWholesaleRecord extends Model
{
    protected $table = 'b0797_record';

    protected $fillable = ['order_no', 'account_name', 'priority_band', 'tax_amount', 'balance_due', 'renewal_on'];

    protected $casts = ['tax_amount' => 'decimal:2', 'balance_due' => 'decimal:2', 'renewal_on' => 'date'];
}
