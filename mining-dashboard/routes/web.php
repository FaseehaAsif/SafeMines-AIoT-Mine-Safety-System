<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GasMonitorController;
use App\Http\Controllers\PredictionController;
use App\Models\SensorReadings;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\DashboardController;
use Carbon\Carbon;
Route::get(
    '/',
    [DashboardController::class,'index']
);


/*Route::get('/gas-monitor', function () {
    return view('Admin/FinalFiles/GasMonitorPage');
});*/

Route::get('/AI-Prediction', function () {
    return view('Admin/FinalFiles/AIpredictionPage');
});


Route::get('/Analytics', function () {
    return view('Admin/FinalFiles/AnalyticsPage');
});
/*Route::get('/Setting', function () {
    return view('Admin/FinalFiles/SettingPage');
});*/

Route::get('/Devices', function () {
    return view('Admin/FinalFiles/DevicesPage');
});
Route::get('/gas-monitor', [GasMonitorController::class, 'index']);
/*Route::get('/Devices', function () {
    return view('Admin/FinalFiles/DevicesPage');
});*/
Route::get('/test-ai', function () {
    return view('test-ai');
});
// ========== AI API ROUTES ==========
Route::prefix('ai')->group(function () {
    Route::get('/health', [App\Http\Controllers\AIPredictionController::class, 'health']);
    Route::post('/predict', [App\Http\Controllers\AIPredictionController::class, 'predict']);
    Route::post('/batch-predict', [App\Http\Controllers\AIPredictionController::class, 'batchPredict']);
    Route::post('/retrain', [App\Http\Controllers\AIPredictionController::class, 'retrain']);
});



Route::get(

    '/AI-Prediction',

    [PredictionController::class, 'predict']
);
Route::get(

    '/Alerts',

    [AlertController::class, 'index']
);

Route::get('/generate-sequence', function () {

    // =====================================================
    // CLEAR OLD TEST DATA (OPTIONAL)
    // =====================================================

    DB::table('ai_predictions')->delete();

DB::table('sensor_readings')->delete();
// ======================================================
// INITIAL VALUES
// STARTING FROM PRECAUTION
// ======================================================

$temperature = 42.0;

$humidity = 82.0;

$methane = 11.0;

$h2s = 42.0;

$co = 480.0;

$co2 = 55.0;

$pressure = 95.0;
$startTime = now()->subSeconds(60 * 3);
// ======================================================
// GENERATE 60 ROWS
// DANGER -> DANGER ESCALATION
// ======================================================

for($i = 0; $i < 60; $i++)
{

    // --------------------------------------------------
    // CONTINUOUS DANGEROUS ESCALATION
    // --------------------------------------------------

    $temperature += rand(1,2) * 0.18;

    $humidity += rand(1,2) * 0.22;

    $methane += rand(1,2) * 0.20;

    $h2s += rand(1,2) * 0.70;

    $co += rand(1,2) * 12;

    $co2 += rand(1,2) * 0.90;

    $pressure -= rand(1,2) * 0.10;

    // --------------------------------------------------
    // DANGER LIMITS
    // KEEP EVERYTHING IN DANGER ZONE
    // --------------------------------------------------

    $temperature = min(50, $temperature);

    $humidity = min(92, $humidity);

    $methane = min(15, $methane);

    $h2s = min(60, $h2s);

    $co = min(700, $co);

    $co2 = min(85, $co2);

    $pressure = max(90, $pressure);

    // --------------------------------------------------
    // INSERT
    // --------------------------------------------------

    SensorReadings::create([

        'temperature' => round($temperature, 2),

        'humidity' => round($humidity, 2),

        'methane' => round($methane, 2),

        'h2s' => round($h2s, 2),

        'carbon_monoxide' => round($co, 2),

        'co2' => round($co2, 2),

        'pressure' => round($pressure, 2),

        'air_quality' => rand(20,45),

          'created_at' => $startTime->copy()->addSeconds($i * 3),

    'updated_at' => $startTime->copy()->addSeconds($i * 3)
    ]);
}

echo "Danger to Danger escalation sequence generated!";

    return "60 temporal sensor rows inserted successfully!";
});


Route::get('/api/live-data', function () {

    $latest = DB::table('sensor_readings')
        ->latest('created_at')
        ->first();

    $history = DB::table('sensor_readings')
        ->latest('created_at')
        ->take(20)
        ->get()
        ->reverse()
        ->values();

    return response()->json([
        'latest' => $latest,
        'history' => $history
    ]);
});
Route::get('/api/live-prediction', function () {

    $latestPrediction = DB::table('ai_predictions')
        ->latest('created_at')
        ->first();

    return response()->json($latestPrediction);

});
Route::get('/api/live-alerts', function () {

    return response()->json(

        DB::table('alerts')
            ->latest('id')
            ->limit(20)
            ->get()

    );

});
Route::get('/api/device-status', function () {

    $latest = SensorReadings::latest('created_at')->first();

    if(!$latest)
    {
        return response()->json([
            'status' => 'Disconnected',
            'secondsAgo' => 999,
            'lastSignal' => 'No Data',
            'transmission' => 0
        ]);
    }
    $secondsAgo =
    abs(
        strtotime(now()) -
        strtotime($latest->created_at)
    );

    if($secondsAgo <= 3)
    {
        $status = 'Active';
        $transmission = 100;
    }
    elseif($secondsAgo <= 6)
    {
        $status = 'Unstable';
        $transmission = 50;
    }
    else
    {
        $status = 'Disconnected';
        $transmission = 0;
    }

   return response()->json([

    'server_now' => now()->toDateTimeString(),

    'last_created_at' => $latest->created_at->toDateTimeString(),

    'secondsAgo' => $secondsAgo,

    'status' => $status,
    
     'lastSignal' =>
        $latest->created_at
            ->format('h:i:s A')

]);
});