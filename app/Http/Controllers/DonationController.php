<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDonationRequest;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DonationController extends Controller
{
    // Form: upload a clothing photo, AI classification, handover details
    public function create(Request $request)
    {
        return view('donations.create', [
            'user'       => $request->user(),
            'categories' => config('ecocycle.categories'),
            'materials'  => config('ecocycle.materials'),
            'methods'    => config('ecocycle.donation_methods'),
            'ai'         => [
                'modelUrl'  => config('ecocycle.tm_model_url'),
                'threshold' => config('ecocycle.review_threshold'),
                'labels'    => config('ecocycle.model_labels'),
            ],
        ]);
    }

    public function store(StoreDonationRequest $request)
    {
        $data = $request->validated();

        // 1. Decide the path (guideline rules):
        //    - no AI result, or confidence below threshold -> admin review
        //    - otherwise follow the final condition chosen by the user
        $aiKey = $data['ai_prediction'] ?? null;
        $confidence = isset($data['ai_confidence']) ? (float) $data['ai_confidence'] : null;
        $needsReview = $aiKey === null || $confidence < config('ecocycle.review_threshold');

        $status = $needsReview
            ? 'pending_review'
            : ($data['condition'] === 'wearable' ? 'donation' : 'upcycle');

        // 2. Store the photo on the configured disk
        $disk = config('ecocycle.photo_disk');
        $path = $request->file('photo')->store('items', $disk);

        try {
            // 3. Store the item (+ donation claim) in one transaction
            $item = DB::transaction(function () use ($request, $data, $aiKey, $confidence, $status, $disk, $path) {
                $item = Item::create([
                    'user_id'       => $request->user()->id,
                    'category'      => $data['category'],
                    'material'      => $data['material'],
                    'weight_kg'     => $data['weight_kg'],
                    'photo_url'     => Storage::disk($disk)->url($path),
                    'ai_prediction' => $aiKey ? config("ecocycle.conditions.$aiKey") : null,
                    'ai_confidence' => $confidence,
                    'status'        => $status,
                ]);

                // Handover details are only needed for wearable clothing.
                if ($data['condition'] === 'wearable') {
                    $item->donationClaim()->create([
                        'phone'  => $data['phone'] ?? null,
                        'city'   => $data['city'],
                        'method' => $data['method'],
                        'notes'  => $data['notes'] ?? null,
                        'status' => $status === 'pending_review' ? 'pending_review' : 'pending',
                    ]);
                }

                return $item;
            });
        } catch (\Throwable $e) {
            // If saving to the database fails, remove the uploaded photo so no orphan file remains.
            Storage::disk($disk)->delete($path);
            throw $e;
        }

        // Note: no impact_logs are created here. Impact is calculated only
        // after the item is completed/verified (Impact Calculator module).
        return redirect()->route('donations.show', $item);
    }

    // Confirmation page after submitting
    public function show(Request $request, Item $item)
    {
        abort_unless((int) $item->user_id === (int) $request->user()->id, 403, 'Kamu tidak punya akses ke halaman ini.');

        $item->load('donationClaim');

        return view('donations.show', [
            'item'    => $item,
            'methods' => config('ecocycle.donation_methods'),
        ]);
    }
}