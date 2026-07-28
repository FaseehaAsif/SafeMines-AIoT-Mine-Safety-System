<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SensorReadings extends Model
{
    protected $fillable = [

        'methane',

        'carbon_monoxide',

        'temperature',

        'humidity',

        'pressure',

        'air_quality',

        'h2s',

        'co2',

        'created_at',

        'updated_at'
    ];
}