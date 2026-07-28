<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Alert;

class AlertController extends Controller
{

    public function index()
    {

        // ============================================
        // FETCH LATEST ALERTS
        // ============================================

        $alerts = Alert::latest()

            ->take(10)

            ->get();

        // ============================================
        // RETURN ALERT PAGE
        // ============================================

        return view(

            'Admin.FinalFiles.AlertsPage',

            compact('alerts')
        );
    }
}
