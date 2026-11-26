<?php

// Login memakai model Pengguna (tabel "pengguna" pada ERD).
return [
    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\Pengguna::class,
        ],
    ],
];
