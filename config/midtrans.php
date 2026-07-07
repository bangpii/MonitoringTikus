<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Midtrans Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk Midtrans Payment Gateway
    | Isi dengan credentials dari akun sandbox Anda
    |
    */

    // Server Key dari Midtrans (isi dengan Server Key Anda)
    'server_key' => env('MIDTRANS_SERVER_KEY', 'Mid-server-CB978BCCaeUTl9-xCpRaEZ3d'),
    
    // Client Key dari Midtrans (isi dengan Client Key Anda)
    'client_key' => env('MIDTRANS_CLIENT_KEY', 'Mid-client-bo_YR2I4Hd-QoAQ2'),
    
    // Mode produksi atau sandbox
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    
    // URL notifikasi (webhook) untuk menerima update pembayaran
    'notification_url' => env('MIDTRANS_NOTIFICATION_URL', 'https://your-domain.com/midtrans/notification'),
    
    // 3D Secure untuk keamanan
    'is_3ds' => env('MIDTRANS_IS_3DS', true),
    
    // Sanitasi input
    'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),
];