<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use App\Models\SensorReadings;
use App\Models\AIPrediction;
use App\Models\Alert;
class PredictionController extends Controller
{
    public function predict()
    {

        // ====================================================
        // GET LATEST SENSOR DATA
        // ====================================================

        $latest = SensorReadings::latest()->first();
// ====================================================
// GET LAST 60 SENSOR READINGS FOR LSTM
// ====================================================

$sequence = SensorReadings::latest()

    ->take(60)

    ->get()

    ->reverse()

    ->values();


// ====================================================
// CREATE TEMPORAL SEQUENCE
// ====================================================

$lstmSequence = [];

foreach($sequence as $row)
{
    $lstmSequence[] = [

        (float) $row->temperature,

        (float) $row->humidity,

        (float) $row->methane,

        (float) $row->h2s,

        (float) $row->carbon_monoxide,

        (float) $row->co2,

        (float) $row->pressure
    ];
}
      
// ====================================================
// ENSURE 60 ROWS EXIST
// ====================================================

if(count($lstmSequence) < 60)
{
    return "Not enough sensor rows for LSTM sequence.";
}
  // ====================================================
        // SEND DATA TO FASTAPI
        // ====================================================
        $response = Http::post(

    'http://127.0.0.1:8000/predict',

    [

        "Temperature" =>
            (float) $latest->temperature,

        "Humidity" =>
            (float) $latest->humidity,

        "Methane" =>
            (float) $latest->methane,

        "H2S" =>
            (float) $latest->h2s,

        "CO" =>
            (float) $latest->carbon_monoxide,

        "CO2" =>
            (float) $latest->co2,

        "Pressure" =>
            (float) $latest->pressure,

            "LSTM_Sequence" => $lstmSequence
    ]
);
        // ====================================================
        // GET AI RESPONSE
        // ====================================================

        $prediction = $response->json();

        // ====================================================
// CURRENT RISK CALCULATION
// BASED ON RF + IF
// ====================================================

$current = $prediction['current_condition'];

$anomaly = $prediction['anomaly_status'];


// ----------------------------------------------------
// BASE RISK FROM RANDOM FOREST
// ----------------------------------------------------

if($current == "Safe")
{
    $riskPercent = 20;
}

elseif($current == "Precaution")
{
    $riskPercent = 45;
}

elseif($current == "Warning")
{
    $riskPercent = 75;
}

elseif($current == "Danger")
{
    $riskPercent = 90;
}

else
{
    $riskPercent = 50;
}


// ----------------------------------------------------
// BOOST RISK IF ANOMALY DETECTED
// ----------------------------------------------------

if($anomaly == "ANOMALY DETECTED")
{
    $riskPercent += 5;
}


// ----------------------------------------------------
// LIMIT TO 100
// ----------------------------------------------------

$riskPercent = min($riskPercent, 100);
// ====================================================
// STORE AI PREDICTION IN DATABASE
// ====================================================

AIPrediction::create([

    'sensor_id' => $latest->id,

    'current_condition' =>
        $prediction['current_condition'],

    'anomaly_status' =>
        $prediction['anomaly_status'],

    'anomaly_score' =>
        $prediction['anomaly_score'],

    'future_prediction' =>
        $prediction['future_prediction'],

    'risk_percent' =>
        $riskPercent
        
]);
// ====================================================
//PREDICTIVE ALERT
// ====================================================
if($prediction['future_prediction'] == "Danger")
{

    $existing = Alert::where(

        'sensor_id',

        $latest->id

    )

    ->where(

        'alert_type',

        'Predictive'

    )

    ->first();

    if(!$existing)
    {

        Alert::create([

            'sensor_id' => $latest->id,

            'alert_type' => 'Predictive',

            'message' =>
                'AI predicts dangerous escalation within next 5 minutes',

            'severity' => 'High',

            'risk_score' => $riskPercent
        ]);

    }

}
// ====================================================
//CURRENT ALERT
// ====================================================
if($current == "Danger")
{

    $existing = Alert::where(

        'sensor_id',

        $latest->id

    )

    ->where(

        'alert_type',

        'Critical'

    )

    ->first();

    if(!$existing)
    {

        Alert::create([

            'sensor_id' => $latest->id,

            'alert_type' => 'Critical',

            'message' =>
                'Critical mine safety risk detected',

            'severity' => 'Critical',

            'risk_score' => $riskPercent
        ]);

    }

}
// ====================================================
// ANOMOLY ALERT
// ====================================================
if($prediction['anomaly_status'] == "ANOMALY DETECTED")
{

    $existing = Alert::where(

        'sensor_id',

        $latest->id

    )

    ->where(

        'alert_type',

        'Anomaly'

    )

    ->first();

    if(!$existing)
    {

        Alert::create([

            'sensor_id' => $latest->id,

            'alert_type' => 'Anomaly',

            'message' =>
                'Abnormal environmental behavior detected',

            'severity' => 'Medium',

            'risk_score' => $riskPercent
        ]);

    }

}
// ====================================================
// GET LAST 10 RISK VALUES FOR TREND GRAPH
// ====================================================
$ch4Score = max(0, $latest->methane - 10);

$coScore = max(0, $latest->carbon_monoxide - 400);

$h2sScore = max(0, $latest->h2s - 30);

$tempScore = max(0, $latest->temperature - 35);
$totalScore =
    $ch4Score +
    $coScore +
    $h2sScore +
    $tempScore;

if($totalScore > 0)
{
    $contributors = [

        round(($ch4Score / $totalScore) * 100, 1),

        round(($coScore / $totalScore) * 100, 1),

        round(($h2sScore / $totalScore) * 100, 1),

        round(($tempScore / $totalScore) * 100, 1)
    ];
}
else
{
    $contributors = [0,0,0,0];
}

$riskRecords = DB::table('ai_predictions')
    ->latest('id')
    ->limit(20)
    ->get()
    ->reverse()
    ->values();

$riskHistory = $riskRecords
    ->pluck('risk_percent')
    ->toArray();

$riskLabels = $riskRecords
    ->map(function($row)
    {
        return \Carbon\Carbon::parse(
            $row->created_at
        )->format('H:i:s');
    })
    ->toArray();      
// ====================================================
        // RETURN TO AI PAGE
        // ====================================================

        return view(

            'Admin.FinalFiles.AIpredictionPage',

            compact(
                'prediction',
                'latest',
                'riskPercent',
                'riskHistory',
                'contributors',
                'riskLabels'
            )
        );
    }
}