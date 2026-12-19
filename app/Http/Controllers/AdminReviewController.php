<?php

namespace App\Http\Controllers;

use App\Models\AiReviewLog;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Admin review for items the AI was not confident about (< threshold) or could not classify.
 * Every decision is written to ai_review_logs so AI accuracy can be reported (Stage 7).
 */
class AdminReviewController extends Controller
{
    public function show(Item $item)
    {
        $item->load('user', 'donationClaim', 'upcycleRequest', 'aiReviewLogs');

        return view('admin.review', [
            'item'       => $item,
            'conditions' => config('ecocycle.conditions'),
            'methods'    => config('ecocycle.donation_methods'),
        ]);
    }

    public function update(Request $request, Item $item)
    {
        abort_unless($item->status === 'pending_review', 422, 'This item has already been reviewed.');

        $conditions = config('ecocycle.conditions');

        $data = $request->validate([
            'decision' => ['required', Rule::in(array_keys($conditions))],
            'reason'   => ['nullable', 'string', 'max:1000'],
        ]);

        $decision = $conditions[$data['decision']];                 // 'Wearable' | 'Damaged'
        $isOverride = $item->ai_prediction !== null && $item->ai_prediction !== $decision;

        if ($isOverride && blank($data['reason'] ?? null)) {
            return back()->withErrors(['reason' => 'Please explain why you changed the AI prediction.'])->withInput();
        }

        DB::transaction(function () use ($item, $data, $decision) {
            $item->load('donationClaim', 'upcycleRequest');

            if ($data['decision'] === 'wearable') {
                $item->update(['status' => 'donation']);
                $item->donationClaim?->update(['status' => 'pending']);
                $item->upcycleRequest?->update(['status' => 'cancelled']);
            } else {
                $item->update(['status' => 'upcycle']);
                $item->donationClaim?->update(['status' => 'cancelled']);
                $item->upcycleRequest()->updateOrCreate([], ['status' => 'pending']);
            }

            AiReviewLog::create([
                'item_id'         => $item->id,
                'prediksi_ai'     => $item->ai_prediction ?? 'No prediction',
                'confidence'      => $item->ai_confidence,
                'keputusan_admin' => $decision,
                'alasan'          => $data['reason'] ?? null,
            ]);
        });

        return redirect()->route('dashboard.admin')
            ->with('success', "Item #{$item->id} moved to the ".($data['decision'] === 'wearable' ? 'donation' : 'upcycle').' path.');
    }
}
