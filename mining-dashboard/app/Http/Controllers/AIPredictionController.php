<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AIPredictionController extends Controller
{
    protected $pythonApiUrl;
    
    public function __construct()
    {
        $this->pythonApiUrl = env('PYTHON_API_URL', 'http://localhost:5000');
    }
    
    public function health()
    {
        try {
            $response = Http::timeout(5)->get("{$this->pythonApiUrl}/health");
            
            if ($response->successful()) {
                return response()->json($response->json());
            }
            
            return response()->json([
                'models_loaded' => false,
                'status' => 'unavailable'
            ], 503);
        } catch (\Exception $e) {
            return response()->json([
                'models_loaded' => false,
                'status' => 'error',
                'error' => $e->getMessage()
            ], 503);
        }
    }
    
    public function predict(Request $request)
    {
        $validated = $request->validate([
            'temperature' => 'required|numeric',
            'humidity' => 'required|numeric',
            'methane' => 'required|numeric',
            'h2s' => 'required|numeric',
            'co' => 'required|numeric',
            'co2' => 'required|numeric',
            'pressure' => 'required|numeric',
        ]);
        
        $sensorData = [
            'Temperature' => (float)$validated['temperature'],
            'Humidity' => (float)$validated['humidity'],
            'Methane' => (float)$validated['methane'],
            'H2S' => (float)$validated['h2s'],
            'CO' => (float)$validated['co'],
            'CO2' => (float)$validated['co2'],
            'Pressure' => (float)$validated['pressure'],
            'Danger_Index' => 0
        ];
        
        try {
            $response = Http::timeout(30)->post("{$this->pythonApiUrl}/predict", [
                'data' => $sensorData
            ]);
            
            if ($response->successful()) {
                return response()->json($response->json());
            }
            
            return response()->json([
                'success' => false,
                'error' => 'Prediction failed'
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to connect to AI service'
            ], 500);
        }
    }
    
    public function batchPredict(Request $request)
    {
        $validated = $request->validate([
            'readings' => 'required|array',
            'readings.*.temperature' => 'required|numeric',
            'readings.*.humidity' => 'required|numeric',
            'readings.*.methane' => 'required|numeric',
            'readings.*.h2s' => 'required|numeric',
            'readings.*.co' => 'required|numeric',
            'readings.*.co2' => 'required|numeric',
            'readings.*.pressure' => 'required|numeric',
        ]);
        
        $batchData = [];
        foreach ($validated['readings'] as $reading) {
            $batchData[] = [
                'Temperature' => (float)$reading['temperature'],
                'Humidity' => (float)$reading['humidity'],
                'Methane' => (float)$reading['methane'],
                'H2S' => (float)$reading['h2s'],
                'CO' => (float)$reading['co'],
                'CO2' => (float)$reading['co2'],
                'Pressure' => (float)$reading['pressure'],
                'Danger_Index' => 0
            ];
        }
        
        try {
            $response = Http::timeout(60)->post("{$this->pythonApiUrl}/predict", [
                'data' => $batchData
            ]);
            
            if ($response->successful()) {
                return response()->json($response->json());
            }
            
            return response()->json([
                'success' => false,
                'error' => 'Batch prediction failed'
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to connect to AI service'
            ], 500);
        }
    }
    
    public function retrain(Request $request)
    {
        $validated = $request->validate([
            'data_file' => 'required|string'
        ]);
        
        try {
            $response = Http::timeout(300)->post("{$this->pythonApiUrl}/retrain", [
                'training_data_path' => $validated['data_file']
            ]);
            
            if ($response->successful()) {
                return response()->json($response->json());
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Retraining failed'
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to connect to AI service'
            ], 500);
        }
    }
}