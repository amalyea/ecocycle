<?php

/*
|--------------------------------------------------------------------------
| EcoCycle Settings (shared by the Donation, Upcycle and Admin modules)
|--------------------------------------------------------------------------
|
| One place for the values every module uses, so they are not hardcoded
| inside controllers or Blade views. Category keys must stay in sync with
| config/impact.php (impact factors are looked up by category key).
|
*/

return [

    // Disk for clothing photos. "public" for local development
    // (run: php artisan storage:link). For Vercel, point this to the
    // external storage disk the team configures (Supabase / Cloudinary).
    'photo_disk' => env('ECOCYCLE_PHOTO_DISK', 'public'),

    // Teachable Machine model folder URL (must contain model.json + metadata.json).
    // Empty = use the model bundled in public/models/clothing/.
    'tm_model_url' => env('TM_MODEL_URL'),

    'admin' => [
        'name'     => env('ECOCYCLE_ADMIN_NAME', 'Admin EcoCycle'),
        'email'    => env('ECOCYCLE_ADMIN_EMAIL'),
        'password' => env('ECOCYCLE_ADMIN_PASSWORD'),
    ],

    // AI predictions below this confidence (%) go to admin review.
    'review_threshold' => 70,

    // Condition key => value stored in items.ai_prediction and ai_review_logs.
    'conditions' => [
        'wearable' => 'Wearable',
        'damaged'  => 'Damaged',
    ],

    // Teachable Machine class names that map to each condition key (case-insensitive).
    // The bundled model (public/models/clothing/metadata.json) uses "wearable" / "damaged".
    'model_labels' => [
        'wearable' => ['wearable', 'layak pakai'],
        'damaged'  => ['damaged', 'rusak'],
    ],

    // Stored key => label shown in the UI.
    'categories' => [
        'tshirt'   => 'T-shirt',
        'shirt'    => 'Shirt',
        'trousers' => 'Trousers',
        'jeans'    => 'Jeans',
        'jacket'   => 'Jacket',
        'sweater'  => 'Sweater',
    ],

    'materials' => [
        'cotton'    => 'Cotton',
        'denim'     => 'Denim',
        'polyester' => 'Polyester',
        'wool'      => 'Wool',
        'other'     => 'Other / mixed',
    ],

    // Handover methods for wearable donations.
    'donation_methods' => [
        'dropoff' => 'Drop-off at collection point',
        'pickup'  => 'Pickup from my location',
    ],

];
