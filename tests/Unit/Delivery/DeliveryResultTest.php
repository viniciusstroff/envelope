<?php

use Envelope\composition\NotificationChannel;
use Envelope\delivery\DeliveryAttempt;
use Envelope\delivery\DeliveryResult;

it('merges attempts from multiple results', function () {
    $left = new DeliveryResult([
        new DeliveryAttempt(NotificationChannel::EMAIL, 'a@example.com', true),
    ]);
    $right = new DeliveryResult([
        new DeliveryAttempt(NotificationChannel::WHATSAPP, '+5511999999999', false, 'timeout'),
    ]);

    $merged = $left->merge($right);

    expect($merged->attempts)->toHaveCount(2)
        ->and($merged->isSuccessful())->toBeFalse();
});

it('is successful when every attempt succeeds', function () {
    $result = new DeliveryResult([
        new DeliveryAttempt(NotificationChannel::EMAIL, 'a@example.com', true),
        new DeliveryAttempt(NotificationChannel::WHATSAPP, '+5511999999999', true),
    ]);

    expect($result->isSuccessful())->toBeTrue();
});
