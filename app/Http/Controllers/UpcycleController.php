<?php

namespace App\Http\Controllers;

use App\Models\Craftsman;
use App\Models\ImpactLog;

class UpcycleController extends Controller
{
    // Upcycle page: how upcycling works + partner craftsmen (with how many products they finished)
    public function index()
    {
        $craftsmen = Craftsman::withCount([
            'upcycleRequests as products_count' => fn ($q) => $q->where('status', 'completed'),
        ])->latest()->get();

        return view('upcycle.index', compact('craftsmen'));
    }

    // Craftsman portfolio: workshop info + every product made from donated clothes
    public function show(Craftsman $craftsman)
    {
        $products = $craftsman->upcycleRequests()
            ->with('item')
            ->where('status', 'completed')
            ->latest('completed_at')
            ->paginate(9);

        // Impact of everything this craftsman upcycled (recorded when each job was completed)
        $itemIds = $craftsman->upcycleRequests()->where('status', 'completed')->pluck('item_id');
        $impact = [
            'products' => $itemIds->count(),
            'water'    => (float) ImpactLog::whereIn('item_id', $itemIds)->sum('water_saved'),
            'co2'      => (float) ImpactLog::whereIn('item_id', $itemIds)->sum('co2_reduced'),
        ];

        return view('upcycle.craftsman', compact('craftsman', 'products', 'impact'));
    }

    // Upcycle uploads now use the shared AI upload form (DonationController):
    // the AI + donor decide whether the item is wearable (donation) or damaged (upcycle),
    // and damaged items get an upcycle_requests row automatically.
    // This route is kept so existing links to "upcycle.create" keep working.
    public function create()
    {
        return redirect()->route('donations.create');
    }
}