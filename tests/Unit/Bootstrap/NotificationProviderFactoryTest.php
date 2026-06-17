<?php

use Envelope\bootstrap\NotificationProviderFactory;
use Envelope\delivery\MultiChannelDispatcher;

it('builds the default multichannel sender from config arrays', function () {
    $sender = NotificationProviderFactory::create([
        'email' => [
            'host' => 'smtp.example.com',
            'port' => 587,
            'username' => 'user@example.com',
            'password' => 'secret',
            'encryption' => 'tls',
            'from_name' => 'Envelope',
            'from_address' => 'noreply@example.com',
        ],
        'whatsapp' => [
            'api_token' => 'token',
            'phone_number_id' => '123',
            'from_number' => '+5511999999999',
        ],
    ]);

    expect($sender)->toBeInstanceOf(MultiChannelDispatcher::class);
});
