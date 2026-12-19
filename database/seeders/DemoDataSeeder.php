<?php

namespace Database\Seeders;

use App\Models\Craftsman;
use App\Models\Item;
use App\Models\UpcycleRequest;
use App\Models\User;
use App\Services\ImpactCalculator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * DATA DEMO (untuk presentasi / testing). Jangan dijalankan di website asli.
 *   php artisan migrate:fresh
 *   php artisan db:seed --class=DemoDataSeeder
 *
 * Akun demo (password semuanya "password"):
 *   admin@ecocycle.test | donor@ecocycle.test | craftsman@ecocycle.test
 *
 * PERINGATAN: migrate:fresh menghapus SEMUA data di database.
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $calculator = app(ImpactCalculator::class);

        // Hapus foto upload saat testing (hanya di komputer lokal)
        if (app()->environment('local')) {
            $disk = Storage::disk(config('ecocycle.photo_disk'));
            $disk->deleteDirectory('items');
            $disk->deleteDirectory('products');
            $disk->deleteDirectory('avatars');
        }

        // "role" tidak mass-assignable, jadi pakai forceCreate().
        User::forceCreate([
            'name' => 'Admin EcoCycle', 'email' => 'admin@ecocycle.test',
            'password' => 'password', 'role' => 'admin', 'email_verified_at' => now(),
        ]);

        $donor = User::forceCreate([
            'name' => 'Wendy Lanjaya', 'email' => 'donor@ecocycle.test',
            'password' => 'password', 'role' => 'donor', 'email_verified_at' => now(),
        ]);

        $craftsmanUser = User::forceCreate([
            'name' => 'Sari Crafts', 'email' => 'craftsman@ecocycle.test',
            'password' => 'password', 'role' => 'craftsman', 'email_verified_at' => now(),
        ]);

        // Profil bengkel demo
        $craftsman = Craftsman::create([
            'user_id'            => $craftsmanUser->id,
            'workshop_name'      => 'Sari Upcycle Studio',
            'specialty'          => 'Denim and cotton upcycling',
            'accepted_materials' => ['denim', 'cotton'],
            'city'               => 'Denpasar',
        ]);

        // Completed items (these create impact_logs)
        // [category, material, weight_kg, status, ai_prediction, ai_confidence, months_ago]
        $rows = [
            // Keys follow config/ecocycle.php (categories + materials)
            ['tshirt', 'cotton', 0.30, 'donation', 'Wearable', 88, 0],
            ['jeans', 'denim', 0.80, 'upcycle', 'Damaged', 84, 1],
            ['jacket', 'polyester', 0.70, 'donation', 'Wearable', 79, 1],
            ['tshirt', 'polyester', 0.25, 'upcycle', 'Damaged', 90, 2],
            ['jeans', 'denim', 0.70, 'upcycle', 'Damaged', 81, 3],
            ['tshirt', 'cotton', 0.35, 'donation', 'Wearable', 86, 3],
            ['jeans', 'denim', 0.90, 'donation', 'Wearable', 89, 4],
            ['jacket', 'cotton', 0.60, 'donation', 'Wearable', 93, 5],
            ['sweater', 'wool', 0.40, 'donation', 'Wearable', 92, 5],
            // Low AI confidence (< 70%): waits for admin review, no impact yet
            ['tshirt', 'polyester', 0.25, 'pending_review', 'Damaged', 58, 0],
            ['jeans', 'cotton', 0.50, 'pending_review', 'Wearable', 64, 0],
        ];

        foreach ($rows as [$category, $material, $kg, $status, $prediction, $confidence, $monthsAgo]) {
            $date = now()->subMonths($monthsAgo)->subDays(rand(0, 10));

            $itemId = DB::table('items')->insertGetId([
                'user_id' => $donor->id, 'name' => config("ecocycle.categories.$category").' ('.config("ecocycle.materials.$material").')',
                'category' => $category, 'material' => $material, 'weight_kg' => $kg,
                'status' => $status, 'ai_prediction' => $prediction, 'ai_confidence' => $confidence,
                // Demo photos from public/images
                'photo_url' => $prediction === 'Wearable' ? '/images/donate-clothes.jpg' : '/images/upcycle-clothes.jpg',
                'created_at' => $date, 'updated_at' => $date,
            ]);

            $item = Item::find($itemId);

            // Pathway record, same as the upload form creates
            if ($prediction === 'Wearable') {
                $item->donationClaim()->create([
                    'city' => 'Denpasar', 'method' => 'dropoff',
                    'status' => $status === 'pending_review' ? 'pending_review' : 'completed',
                    'completed_at' => $status === 'pending_review' ? null : $date,
                ]);
            } elseif ($status === 'pending_review') {
                $item->upcycleRequest()->create(['status' => 'pending_review']);
            }

            if ($status === 'pending_review') {
                continue;
            }

            if ($status === 'upcycle') {
                UpcycleRequest::create([
                    'item_id' => $item->id, 'craftsman_id' => $craftsman->id,
                    'status' => 'completed', 'completed_at' => $date,
                    // What the damaged item became (demo values)
                    'product_name' => ['jeans' => 'Denim tote bag', 'tshirt' => 'Patchwork pouch'][$category] ?? 'Upcycled accessory',
                ]);
            }

            // Impact is calculated by the team's service, only for completed items.
            $calculator->record($item, $status);

            DB::table('impact_logs')->where('item_id', $item->id)
                ->update(['created_at' => $date, 'updated_at' => $date]);
        }

        // Open work (NOT completed yet, so no impact): shows up in the craftsman queue and admin donations
        // [category, material, weight_kg, status, notes]
        $open = [
            ['jeans', 'denim', 0.70, 'upcycle', 'Torn at both knees, maybe a tote bag?'],
            ['tshirt', 'cotton', 0.25, 'upcycle', 'Big stain on the front'],
            ['jacket', 'polyester', 0.80, 'upcycle', 'Broken zipper'],
            ['shirt', 'cotton', 0.30, 'donation', 'Still like new'],
        ];

        foreach ($open as [$category, $material, $kg, $status, $notes]) {
            $item = Item::create([
                'user_id' => $donor->id, 'name' => config("ecocycle.categories.$category").' ('.config("ecocycle.materials.$material").')',
                'category' => $category, 'material' => $material, 'weight_kg' => $kg, 'status' => $status,
                'ai_prediction' => $status === 'donation' ? 'Wearable' : 'Damaged', 'ai_confidence' => 91,
                'photo_url' => $status === 'donation' ? '/images/donate-clothes.jpg' : '/images/upcycle-clothes.jpg',
            ]);

            $status === 'donation'
                ? $item->donationClaim()->create(['city' => 'Denpasar', 'method' => 'pickup', 'notes' => $notes, 'status' => 'pending'])
                : $item->upcycleRequest()->create(['status' => 'pending', 'notes' => $notes]);
        }
    }
}