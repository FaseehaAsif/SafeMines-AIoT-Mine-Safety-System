<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\SensorReadings;

class GasMonitorController extends Controller
{
    public function index()
    {

        // ====================================================
        // LATEST READING FOR CARDS
        // ====================================================

        $latest = SensorReadings::latest()->first();

        // ====================================================
        // LAST 10 READINGS FOR CHART
        // ====================================================

        $readings = SensorReadings::latest()

            ->take(10)

            ->get()

            ->reverse();

        // ====================================================
        // CHART LABELS
        // ====================================================

        $labels = $readings->map(

            fn($item) =>

            $item->created_at
                ? $item->created_at->format('H:i')
                : 'N/A'
        );

        // ====================================================
        // CHART DATA
        // ====================================================

        $co2 = $readings->pluck('co2');

        $co = $readings->pluck('carbon_monoxide');

        $h2s = $readings->pluck('h2s');

        $ch4 = $readings->pluck('methane');

        // ====================================================
        // RETURN VIEW
        // ====================================================

        return view(

            'Admin.FinalFiles.GasMonitorPage',

            compact(

                'latest',

                'labels',

                'co2',

                'co',

                'h2s',

                'ch4'
            )
        );
    }
}