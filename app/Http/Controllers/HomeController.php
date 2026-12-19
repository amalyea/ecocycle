<?php

namespace App\Http\Controllers;

use App\Models\ImpactLog;

class HomeController extends Controller
{
    public function index()
    {
        // Real data: impact_logs only exist for completed/verified items.
        return view('home.home', [
            'impact' => [
                'items' => ImpactLog::count(),
                'water' => ImpactLog::sum('water_saved'),
                'co2'   => ImpactLog::sum('co2_reduced'),
            ],
        ]);
    }
}
