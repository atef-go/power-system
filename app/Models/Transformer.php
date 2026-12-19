<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transformer extends Model
{
     protected $fillable = [
        'location', // الموقع الجديد
        'installation_location',
        'transformer_type',
        'transformer_capacity_kva',
        'date_entered_into_service',
        'maintenance_date',
        'installation_date',
        'maintenance_cost', 
        'amount_received',
              
    ];
}
