<?php
namespace App\Http\Controllers;

use App\Models\ImpactLog;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    // Arahkan ke dashboard sesuai role
    public function index(Request $request)
    {
        return $request->user()->role === 'admin'
            ? redirect()->route('dashboard.admin')
            : redirect()->route('dashboard.user');
    }

    public function user(Request $request)
    {
        $uid = $request->user()->id;

        $logs = ImpactLog::whereHas('item', fn ($q) => $q->where('user_id', $uid))->get();

        $summary = [
            'co2'   => $logs->sum('kg_co2'),
            'air'   => $logs->sum('liter_air'),
            'items' => Item::where('user_id', $uid)->count(),
        ];

        // Tren bulanan (6 bulan terakhir), dihitung di PHP supaya jalan di Postgres & MySQL
        $monthly = $logs->groupBy(fn ($l) => $l->created_at->format('Y-m'))->sortKeys()->take(-6);
        $trend = [
            'labels' => $monthly->keys()->map(fn ($k) => \Carbon\Carbon::createFromFormat('Y-m', $k)->translatedFormat('M Y'))->values(),
            'co2'    => $monthly->map->sum('kg_co2')->values(),
            'air'    => $monthly->map->sum('liter_air')->values(),
        ];

        $categories = Item::where('user_id', $uid)
            ->select('category', DB::raw('count(*) as total'))
            ->groupBy('category')->pluck('total', 'category');

        $items = Item::with('impactLog')->where('user_id', $uid)->latest()->paginate(5);

        return view('dashboard.user', compact('summary', 'trend', 'categories', 'items'));
    }

    public function admin()
    {
        $stats = [
            'total'    => Item::count(),
            'flagged'  => Item::where('status', 'pending_review')->count(),
            'donation' => Item::where('status', 'donation')->count(),
            'upcycle'  => Item::where('status', 'upcycle')->count(),
            'air'      => ImpactLog::sum('liter_air'),
            'co2'      => ImpactLog::sum('kg_co2'),
        ];

        // Statistik akurasi AI dari tabel ai_review_logs (Tahap 7)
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
