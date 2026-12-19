<?php

namespace App\Http\Controllers;

use App\Models\ImpactLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImpactController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $impactLogs = ImpactLog::where('user_id', $userId)
            ->with('item')
            ->latest()
            ->get();

        $totalWaterSaved = $impactLogs->sum('water_saved');
        $totalCo2Reduced = $impactLogs->sum('co2_reduced');
        $totalItems = $impactLogs->count();

        return view('dashboard.impact', compact(
            'impactLogs',
            'totalWaterSaved',
            'totalCo2Reduced',
            'totalItems'
        ));
    }
}
