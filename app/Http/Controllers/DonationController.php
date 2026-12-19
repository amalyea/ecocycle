<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDonationRequest;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * One upload form for every clothing item.
 * The AI (Teachable Machine, runs in the browser) classifies the photo AUTOMATICALLY:
 *   wearable -> donation path (donation_claims)
 *   damaged  -> upcycle path  (upcycle_requests)
 *   confidence below threshold / AI could not run -> pending_review (admin decides)
 */
class DonationController extends Controller
{
    public function create(Request $request)
    {
        return view('donations.create', [
            'user'       => $request->user(),
            'categories' => config('ecocycle.categories'),
            'materials'  => config('ecocycle.materials'),
            'methods'    => config('ecocycle.donation_methods'),
            'ai'         => [
                // Bundled model in public/models/clothing/ unless TM_MODEL_URL is set
                'modelUrl'  => config('ecocycle.tm_model_url') ?: asset('models/clothing/'),
                'threshold' => config('ecocycle.review_threshold'),
                'labels'    => config('ecocycle.model_labels'),
            ],
        ]);
    }

    public function store(StoreDonationRequest $request)
    {
        $data = $request->validated();

        // 1. Decide the path from the AI result (no manual choice by the user):
        //    - no AI result, or confidence below threshold -> admin review
        //    - otherwise wearable -> donation, damaged -> upcycle
        $aiKey = $data['ai_prediction'] ?? null;   // 'wearable' | 'damaged' | null
        $confidence = isset($data['ai_confidence']) ? (float) $data['ai_confidence'] : null;
        $needsReview = $aiKey === null || $confidence < config('ecocycle.review_threshold');

        $status = $needsReview
            ? 'pending_review'
            : ($aiKey === 'wearable' ? 'donation' : 'upcycle');

        // 2. Store the photo on the configured disk
        $disk = config('ecocycle.photo_disk');
        $path = $request->file('photo')->store('items', $disk);

        try {
            // 3. Store the item + its pathway record in one transaction
            $item = DB::transaction(function () use ($request, $data, $aiKey, $confidence, $status, $disk, $path) {
                $item = Item::create([
                    'user_id'       => $request->user()->id,
                    'name'          => $data['name'] ?? null,
                    'category'      => $data['category'],
                    'material'      => $data['material'],
                    'weight_kg'     => $data['weight_kg'],
                    'photo_url'     => Storage::disk($disk)->url($path),
                    'ai_prediction' => $aiKey ? config("ecocycle.conditions.$aiKey") : null,
                    'ai_confidence' => $confidence,
                    'status'        => $status,
                ]);

                $pathwayStatus = $status === 'pending_review' ? 'pending_review' : 'pending';

                if ($aiKey === 'wearable') {
                    // Handover details are only needed for wearable clothing.
                    $item->donationClaim()->create([
                        'phone'  => $data['phone'] ?? null,
                        'city'   => $data['city'],
                        'method' => $data['method'],
                        'notes'  => $data['notes'] ?? null,
                        'status' => $pathwayStatus,
                    ]);
                } elseif ($aiKey === 'damaged') {
                    // Damaged clothing joins the upcycle queue for craftsmen (Upcycle module).
                    $item->upcycleRequest()->create([
                        'status' => $pathwayStatus,
                        'notes'  => $data['notes'] ?? null,
                    ]);
                }

                // No AI result at all: no pathway record yet, the admin decides on the review page.

                return $item;
            });
        } catch (\Throwable $e) {
            // If saving to the database fails, remove the uploaded photo so no orphan file remains.
            Storage::disk($disk)->delete($path);
            throw $e;
        }

        // No impact_logs here: impact is recorded only when an item is completed/verified.
        return redirect()->route('donations.show', $item);
    }

    // Confirmation page after submitting
    public function show(Request $request, Item $item)
    {
        abort_unless((int) $item->user_id === (int) $request->user()->id, 403, 'Kamu tidak punya akses ke halaman ini.');

        $item->load('donationClaim', 'upcycleRequest.craftsman', 'impactLog');
        
        return view('donations.show', [
            'item'    => $item,
            'methods' => config('ecocycle.donation_methods'),
        ]);
    }
}