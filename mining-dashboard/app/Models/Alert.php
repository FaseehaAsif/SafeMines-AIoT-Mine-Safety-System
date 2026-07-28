<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
   protected $fillable = [

    'sensor_id',

    'alert_type',

    'message',

    'severity',

    'risk_score'
];
}
