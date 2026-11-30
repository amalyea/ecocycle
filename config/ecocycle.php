<?php

/*
|--------------------------------------------------------------------------
| EcoCycle Module Settings (Donation)
|--------------------------------------------------------------------------
|
| Central place for values used by the Donation module, so they are not
| hardcoded inside controllers or Blade views.
|
*/

return [

    // Disk used to store clothing photos. Default "public" for local development.
    // When the team decides on the external storage provider, only this env value changes.
    'photo_disk' => env('ECOCYCLE_PHOTO_DISK', 'public'),

    // Teachable Machine model folder URL (must end with "/"),
    // e.g. https://teachablemachine.withgoogle.com/models/XXXX/
    // When empty, the AI step is skipped and the item is sent to admin review.
    'tm_model_url' => env('TM_MODEL_URL'),

    // AI predictions below this confidence (in %) are sent to admin review (guideline rule).
    'review_threshold' => 70,

    // Condition keys used by the form => value stored in items.ai_prediction.
    // Stored values follow the existing data in DatabaseSeeder ("Layak Pakai" / "Rusak").
    'conditions' => [
        'wearable' => 'Layak Pakai',
        'damaged'  => 'Rusak',
    ],

    // Teachable Machine class names that map to each condition key (case-insensitive).
    // Adjust to the class names used when the model was trained.
    'model_labels' => [
        'wearable' => ['Wearable', 'Layak Pakai'],
        'damaged'  => ['Damaged', 'Rusak'],
    ],

    // Stored value => English label. Stored values follow DatabaseSeeder
    // (they are also the keys used for environmental impact factors).
    'categories' => [
        'Kaos'    => 'T-shirt',
        'Kemeja'  => 'Shirt',
        'Celana'  => 'Trousers',
        'Jeans'   => 'Jeans',
        'Jaket'   => 'Jacket',
        'Sweater' => 'Sweater',
    ],

    'materials' => [
        'Katun'     => 'Cotton',
        'Denim'     => 'Denim',
        'Poliester' => 'Polyester',
        'Wol'       => 'Wool',
    ],

    // Handover methods for wearable donations (from the "Preferred Method" field).
    'donation_methods' => [
        'dropoff' => 'Drop-off at collection point',
        'pickup'  => 'Pickup from my location',
    ],

];