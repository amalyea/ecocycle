<?php

namespace App\Http\Controllers;

use App\Models\UpcycleRequest;
use App\Services\ImpactCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Craftsman module (role: craftsman).
 * Flow of an upcycle request: pending -> accepted -> in_progress -> completed.
 * When it is completed, the environmental impact is recorded for the donor.
 */
class CraftsmanController extends Controller
{
    // ---------- Workshop profile ----------

    public function editProfile(Request $request)
    {
        return view('craftsman.profile', [
            'craftsman' => $request->user()->craftsman,   // null the first time
            'materials' => config('ecocycle.materials'),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'workshop_name'        => ['required', 'string', 'max:100'],
            'specialty'            => ['nullable', 'string', 'max:150'],
            'city'                 => ['nullable', 'string', 'max:100'],
            'phone'                => ['nullable', 'string', 'max:20'],
            'accepted_materials'   => ['nullable', 'array'],
            'accepted_materials.*' => [Rule::in(array_keys(config('ecocycle.materials')))],
        ]);

        $data['accepted_materials'] = array_values($data['accepted_materials'] ?? []);

        $request->user()->craftsman()->updateOrCreate([], $data);

        return redirect()->route('craftsman.requests.index')->with('success', 'Workshop profile saved.');
    }

    // ---------- Upcycle queue ----------

    public function index(Request $request)
    {
        $craftsman = $request->user()->craftsman;

        // A craftsman needs a workshop profile before taking requests
        if (! $craftsman) {
            return redirect()->route('craftsman.profile.edit')
                ->with('info', 'Set up your workshop profile first, so we can match clothes to the materials you work with.');
        }

        $show = $request->query('show', 'matching');   // matching | all

        // Requests nobody has taken yet (damaged items approved for upcycling)
        $available = UpcycleRequest::with('item.user')
            ->where('status', 'pending')
            ->whereNull('craftsman_id')
            ->whereHas('item', fn ($q) => $q->where('status', 'upcycle'))
            ->oldest()
            ->get()
            // Matching materials first
            ->sortByDesc(fn ($r) => $craftsman->accepts($r->item->material))
            ->values();

        $matchingCount = $available->filter(fn ($r) => $craftsman->accepts($r->item->material))->count();

        if ($show === 'matching') {
            $available = $available->filter(fn ($r) => $craftsman->accepts($r->item->material))->values();
        }

        // Requests this craftsman has taken
        $jobs = $craftsman->upcycleRequests()->with('item')->latest('updated_at')->get();

        $stats = [
            'available' => $matchingCount,
            'active'    => $jobs->whereIn('status', ['accepted', 'in_progress'])->count(),
            'completed' => $jobs->where('status', 'completed')->count(),
        ];

        return view('craftsman.requests', compact('craftsman', 'available', 'jobs', 'stats', 'show'));
    }

    public function accept(Request $request, UpcycleRequest $upcycleRequest)
    {
        $craftsman = $request->user()->craftsman;
        abort_unless($craftsman, 403, 'Set up your workshop profile first.');

        // Lock the row so two craftsmen cannot take the same request at the same time
        $taken = DB::transaction(function () use ($upcycleRequest, $craftsman) {
            $fresh = UpcycleRequest::whereKey($upcycleRequest->id)->lockForUpdate()->first();

            if ($fresh->status !== 'pending' || $fresh->craftsman_id !== null) {
                return false;
            }

            $fresh->update(['craftsman_id' => $craftsman->id, 'status' => 'accepted']);

            return true;
        });

        return redirect()->route('craftsman.requests.index')->with(
            $taken ? 'success' : 'info',
            $taken ? 'Request accepted. You can find it under "My jobs".' : 'Sorry, another craftsman already took this request.'
        );
    }

    public function start(Request $request, UpcycleRequest $upcycleRequest)
    {
        $this->authorizeJob($request, $upcycleRequest, ['accepted']);

        $upcycleRequest->update(['status' => 'in_progress']);

        return redirect()->route('craftsman.requests.index')->with('success', 'Marked as in progress.');
    }

    public function complete(Request $request, UpcycleRequest $upcycleRequest, ImpactCalculator $calculator)
    {
        $this->authorizeJob($request, $upcycleRequest, ['accepted', 'in_progress']);

        $data = $request->validate([
            'product_name'  => ['required', 'string', 'max:100'],
            'product_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $disk = config('ecocycle.photo_disk');
        $path = $request->hasFile('product_photo') ? $request->file('product_photo')->store('products', $disk) : null;

        try {
            DB::transaction(function () use ($upcycleRequest, $data, $disk, $path, $calculator) {
                $upcycleRequest->update([
                    'status'            => 'completed',
                    'product_name'      => $data['product_name'],
                    'product_photo_url' => $path ? Storage::disk($disk)->url($path) : null,
                    'completed_at'      => now(),
                ]);

                // The item is done: record water + CO2 saved for the donor (only now, not at upload)
                $calculator->record($upcycleRequest->item, 'upcycle');
            });
        } catch (\Throwable $e) {
            if ($path) {
                Storage::disk($disk)->delete($path);
            }
            throw $e;
        }

        return redirect()->route('craftsman.requests.index')
            ->with('success', "Great work! \"{$data['product_name']}\" is completed and the donor's impact has been updated.");
    }

    // Only the craftsman who took the request may change it, and only from the allowed statuses
    private function authorizeJob(Request $request, UpcycleRequest $upcycleRequest, array $allowedStatuses): void
    {
        $craftsman = $request->user()->craftsman;

        abort_unless($craftsman && (int) $upcycleRequest->craftsman_id === (int) $craftsman->id, 403, 'This is not your request.');
        abort_unless(in_array($upcycleRequest->status, $allowedStatuses, true), 422, 'This request cannot be changed anymore.');
    }
}