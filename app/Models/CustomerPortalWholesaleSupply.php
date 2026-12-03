<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPortalWholesaleSupply extends Model
{
    protected $table = 'b0797_supply';

    protected $fillable = ['sku_code', 'next_delivery', 'preferred', 'contact_name', 'contract_until', 'supply_note'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'contract_until' => 'date'];
}
