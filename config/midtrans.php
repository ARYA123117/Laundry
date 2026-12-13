<?php
// Midtrans Snap. Proyek ini disiapkan untuk mode SANDBOX. Kunci diambil dari
// https://dashboard.sandbox.midtrans.com  (Settings > Access Keys). Jangan commit kunci ke git.
return [
    'server_key' => env('MIDTRANS_SERVER_KEY'),
    'client_key' => env('MIDTRANS_CLIENT_KEY'),
    'production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
];
