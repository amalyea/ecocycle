<?php

namespace App\Http\Controllers;

use App\Models\ImpactLog;
use App\Models\Item;
use App\Models\UpcycleRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    // Send the user to the dashboard that matches their role
    public function index(Request $request)
    {
        return match ($request->user()->role) {
            'admin'     => redirect()->route('dashboard.admin'),
            'craftsman' => redirect()->route('craftsman.requests.index'),
            default     => redirect()->route('dashboard.user'),
        };
    }

    public function user(Request $request)
    {
        $uid = $request->user()->id;

        $logs = ImpactLog::where('user_id', $uid)->get();

        $summary = [
            'co2'   => $logs->sum('co2_reduced'),
            'air'   => $logs->sum('water_saved'),
            // Same meaning as the landing page: only items that completed their journey
            'items' => $logs->count(),
            'uploaded' => Item::where('user_id', $uid)->count(),
        ];

        // Monthly trend (last 6 months), grouped in PHP so it works on MySQL and PostgreSQL
        $monthly = $logs->groupBy(fn ($l) => $l->created_at->format('Y-m'))->sortKeys()->take(-6);
        $trend = [
            'labels' => $monthly->keys()->map(fn ($k) => \Carbon\Carbon::createFromFormat('Y-m', $k)->translatedFormat('M Y'))->values(),
            'co2'    => $monthly->map->sum('co2_reduced')->values(),
            'air'    => $monthly->map->sum('water_saved')->values(),
        ];

        $categories = Item::where('user_id', $uid)
            ->select('category', DB::raw('count(*) as total'))
            ->groupBy('category')->pluck('total', 'category')
            ->mapWithKeys(fn ($total, $key) => [config("ecocycle.categories.$key", ucfirst($key)) => $total]);

        $items = Item::with('impactLog', 'donationClaim', 'upcycleRequest')->where('user_id', $uid)->latest()->paginate(5);

        return view('dashboard.user', compact('summary', 'trend', 'categories', 'items'));
    }

    public function admin()
    {
        $stats = [
            'total'    => Item::count(),
            'flagged'  => Item::where('status', 'pending_review')->count(),
            'donation' => Item::where('status', 'donation')->count(),
            'upcycle'  => Item::where('status', 'upcycle')->count(),
            // Work waiting for someone: donations to hand over, upcycle requests not finished
            'donations_open' => Item::where('status', 'donation')->whereDoesntHave('impactLog')->count(),
            'upcycle_open'   => UpcycleRequest::whereIn('status', ['pending', 'accepted', 'in_progress'])->count(),
            'air'      => ImpactLog::sum('water_saved'),
            'co2'      => ImpactLog::sum('co2_reduced'),
        ];

        // AI accuracy statistics from ai_review_logs (Stage 7)
        $ai = ['total' => 0, 'override' => 0, 'accepted_pct' => null];
        if (Schema::hasTable('ai_review_logs')) {
            $ai['total'] = DB::table('ai_review_logs')->count();
            $ai['override'] = DB::table('ai_review_logs')->whereColumn('prediksi_ai', '!=', 'keputusan_admin')->count();
            if ($ai['total'] > 0) {
                $ai['accepted_pct'] = round((1 - $ai['override'] / $ai['total']) * 100);
            }
        }

        $queue = Item::with('user')->where('status', 'pending_review')->latest()->paginate(5);

        return view('dashboard.admin', compact('stats', 'ai', 'queue'));
    }
}