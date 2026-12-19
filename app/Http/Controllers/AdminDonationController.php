<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Services\ImpactCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Admin: manage the donation path.
 * Flow of a donation: pending -> scheduled (handover arranged) -> completed (received).
 * When it is completed, the environmental impact is recorded for the donor.
 */
class AdminDonationController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'open');   // open | completed

        $query = Item::with(['user', 'donationClaim', 'impactLog'])
            ->where('status', 'donation');

        // "Completed" = impact already recorded
        $tab === 'completed'
            ? $query->whereHas('impactLog')->latest('updated_at')
            : $query->whereDoesntHave('impactLog')->oldest();

        $items = $query->paginate(10)->withQueryString();

        $counts = [
            'open'      => Item::where('status', 'donation')->whereDoesntHave('impactLog')->count(),
            'completed' => Item::where('status', 'donation')->whereHas('impactLog')->count(),
        ];

        return view('admin.donations', [
            'items'   => $items,
            'tab'     => $tab,
            'counts'  => $counts,
            'methods' => config('ecocycle.donation_methods'),
        ]);
    }

    public function schedule(Item $item)
    {
        $this->ensureOpenDonation($item);

        $item->donationClaim?->update(['status' => 'scheduled']);

        return back()->with('success', "Handover for item #{$item->id} is marked as scheduled.");
    }

    public function complete(Item $item, ImpactCalculator $calculator)
    {
        $this->ensureOpenDonation($item);

        DB::transaction(function () use ($item, $calculator) {
            $item->donationClaim?->update(['status' => 'completed', 'completed_at' => now()]);

            // The clothes were received: record water + CO2 saved for the donor (only now, not at upload)
            $calculator->record($item, 'donation');
        });

        return back()->with('success', "Item #{$item->id} is completed and the donor's impact has been updated.");
    }

    private function ensureOpenDonation(Item $item): void
    {
        abort_unless($item->status === 'donation', 422, 'This item is not in the donation path.');
        abort_if($item->impactLog()->exists(), 422, 'This donation is already completed.');
    }
}