<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerPortalWholesaleCrew extends Model
{
    protected $table = 'b0797_crew';

    protected $fillable = ['station_name', 'skill_name', 'crew_note', 'shift_name', 'hired_on', 'active_crew'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
