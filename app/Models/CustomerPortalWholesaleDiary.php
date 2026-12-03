<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPortalWholesaleDiary extends Model
{
    protected $table = 'b0797_diary';

    protected $fillable = ['witness_name', 'public_flag', 'diary_note', 'happened_at', 'entry_body', 'severity'];

    protected $casts = ['public_flag' => 'boolean', 'happened_at' => 'datetime'];
}
