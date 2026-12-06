<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Bisnis SAKUBUMI
    |--------------------------------------------------------------------------
    */
    'minimum_pencairan' => (int) env('SAKUBUMI_MIN_PENCAIRAN', 10000),
    'max_upload_kb' => (int) env('SAKUBUMI_MAX_UPLOAD_KB', 5120),
    'max_image_dimension' => (int) env('SAKUBUMI_MAX_IMAGE_PX', 1200),

    'roles' => [
        'nasabah' => 'Nasabah',
        'petugas' => 'Petugas',
        'admin' => 'Admin',
    ],
];
