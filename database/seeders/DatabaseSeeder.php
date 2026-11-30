<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $pass = Hash::make('password');

        $adminId = DB::table('users')->insertGetId([
            'name' => 'Admin EcoCycle', 'email' => 'admin@ecocycle.test', 'password' => $pass,
            'role' => 'admin', 'created_at' => $now, 'updated_at' => $now,
        ]);
        $donorId = DB::table('users')->insertGetId([
            'name' => 'Wendy Lanjaya', 'email' => 'donor@ecocycle.test', 'password' => $pass,
            'role' => 'donor', 'created_at' => $now, 'updated_at' => $now,
        ]);

        // Faktor konversi CONTOH per kg bahan: [liter air, kg CO2].
        // GANTI dengan angka dari riset dan catat sumbernya di laporan.
        $factor = ['Katun' => [2700, 8.0], 'Denim' => [3800, 11.0], 'Poliester' => [60, 9.5], 'Wol' => [1500, 13.0]];

        $rows = [
            ['Kemeja', 'Katun', 0.4, 'donation', 'Layak Pakai', 91, 0],
            ['Kaos', 'Katun', 0.3, 'donation', 'Layak Pakai', 88, 0],
            ['Jeans', 'Denim', 0.8, 'upcycle', 'Rusak', 84, 1],
            ['Jaket', 'Poliester', 0.7, 'donation', 'Layak Pakai', 79, 1],
            ['Kaos', 'Poliester', 0.25, 'upcycle', 'Rusak', 90, 2],
            ['Sweater', 'Wol', 0.6, 'donation', 'Layak Pakai', 93, 2],
            ['Celana', 'Denim', 0.7, 'upcycle', 'Rusak', 81, 3],
            ['Kemeja', 'Katun', 0.35, 'donation', 'Layak Pakai', 86, 3],
            ['Kaos', 'Katun', 0.3, 'upcycle', 'Rusak', 77, 4],
            ['Jeans', 'Denim', 0.9, 'donation', 'Layak Pakai', 89, 4],
            ['Kemeja', 'Katun', 0.4, 'donation', 'Layak Pakai', 92, 5],
            ['Kaos', 'Poliester', 0.25, 'pending_review', 'Rusak', 58, 0],
            ['Celana', 'Katun', 0.5, 'pending_review', 'Layak Pakai', 64, 0],
        ];

        foreach ($rows as [$cat, $mat, $kg, $status, $pred, $conf, $monthsAgo]) {
            $date = now()->subMonths($monthsAgo)->subDays(rand(0, 10));
            $itemId = DB::table('items')->insertGetId([
                'user_id' => $donorId, 'category' => $cat, 'material' => $mat, 'weight_kg' => $kg,
                'status' => $status, 'ai_prediction' => $pred, 'ai_confidence' => $conf,
                'created_at' => $date, 'updated_at' => $date,
            ]);

            if ($status !== 'pending_review') {
                [$air, $co2] = $factor[$mat];
                DB::table('impact_logs')->insert([
                    'item_id' => $itemId, 'liter_air' => $air * $kg, 'kg_co2' => $co2 * $kg,
                    'created_at' => $date, 'updated_at' => $date,
                ]);
            }
        }
    }
}
