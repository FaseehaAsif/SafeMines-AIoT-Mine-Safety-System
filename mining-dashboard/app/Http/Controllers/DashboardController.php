<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\SensorReadings;
use App\Models\AIPrediction;
use App\Models\Alert;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {

        // ====================================================
        // LATEST SENSOR DATA
        // ====================================================

        $latest = SensorReadings::latest()->first();

        // ====================================================
        // LATEST AI RESULT
        // ====================================================

        $latestPrediction = AIPrediction::latest()->first();

        // ====================================================
        // RECENT ALERTS
        // ====================================================

      

        // ====================================================
        // ALERT COUNTS
        // ====================================================

       $totalAlerts = Alert::count();
        // ====================================================
        // LAST 10 SENSOR READINGS
        // ====================================================

        $readings = SensorReadings::latest()
            ->take(10)
            ->get()
            ->reverse();

        // ====================================================
        // TIME LABELS
        // ====================================================
$sensorRecords = DB::table('sensor_readings')
    ->latest('id')
    ->limit(20)
    ->get()
    ->reverse()
    ->values();

$labels = $sensorRecords
    ->map(function($row)
    {
        return \Carbon\Carbon::parse(
            $row->created_at
        )->format('H:i:s');
    })
    ->toArray();
    $ch4 = $sensorRecords
    ->pluck('methane')
    ->toArray();

$co = $sensorRecords
    ->pluck('carbon_monoxide')
    ->toArray();

$h2s = $sensorRecords
    ->pluck('h2s')
    ->toArray();

$co2 = $sensorRecords
    ->pluck('co2')
    ->toArray();

$temperature = $sensorRecords
    ->pluck('temperature')
    ->toArray();

$humidity = $sensorRecords
    ->pluck('humidity')
    ->toArray();

$pressure = $sensorRecords
    ->pluck('pressure')
    ->toArray();

        // ====================================================
        // GAS CHART DATA
        // ====================================================

        $ch4 = $readings->pluck('methane');

        $co = $readings->pluck('carbon_monoxide');

        $h2s = $readings->pluck('h2s');
$co2 = $readings->pluck('co2');

        // ====================================================
        // ENVIRONMENT CHART DATA
        // ====================================================

        $temperature =
            $readings->pluck('temperature');

        $humidity =
            $readings->pluck('humidity');

        $pressure =
            $readings->pluck('pressure');

        // ====================================================
        // AI RISK HISTORY
        // ====================================================

        $riskHistory = AIPrediction::latest()
            ->take(10)
            ->pluck('risk_percent')
            ->reverse()
            ->values();
$riskLabels = [];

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
        // DEVICE STATUS
        // ====================================================

        $deviceStatus = "OFFLINE";

        if($latest)
        {
            $seconds =
                now()->diffInSeconds(
                    $latest->created_at
                );

            if($seconds < 15)
            {
                $deviceStatus = "ACTIVE";
            }
        }

        // ====================================================
        // RETURN VIEW
        // ====================================================
      
        return view(

            'Admin.FinalFiles.MainDashboard',

            compact(

                'latest',
                'latestPrediction',

                

                'totalAlerts',

                'labels',

                'ch4',
                'co',
                'co2',

                'h2s',

                'temperature',
                'humidity',
                'pressure',

                'riskHistory',

                'deviceStatus',
                'riskLabels'
                
            )
        );
    }
}