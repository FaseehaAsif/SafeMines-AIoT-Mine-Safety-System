<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AIPrediction extends Model
{
    protected $table = 'ai_predictions';
    protected $fillable = [

        'sensor_id',

        'current_condition',

        'anomaly_status',

        'anomaly_score',

        'future_prediction',

        'risk_percent'
    ];
}