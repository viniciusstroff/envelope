<?php

return [
    'email' => [
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'username' => 'meuemail@gmail.com',
        'password' => 'senha_app',
        'encryption' => 'tls',
        'from_name' => 'Envelope',
        'from_address' => 'meuemail@gmail.com',
    ],
    'sms' => [
        'account_sid' => 'AC123',
        'auth_token' => 'xyz',
        'from' => '+551199999999'
    ],
    'whatsapp' => [
        'api_token' => 'META_TOKEN',
        'phone_number_id' => '',
        'from_number' => 'whatsapp:+14155238886'
    ],
    'push' => [
        'api_key' => 'FIREBASE_API_KEY'
    ]
];
