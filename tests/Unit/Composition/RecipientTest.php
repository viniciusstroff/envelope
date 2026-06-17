<?php

use Envelope\composition\NotificationChannel;
use Envelope\composition\Recipient;

it('accepts valid phone numbers for whatsapp and sms channels', function () {
    $recipient = new Recipient('Bob', '+5511999999999');

    $recipient->assertValidForChannel(NotificationChannel::WHATSAPP);
    $recipient->assertValidForChannel(NotificationChannel::SMS);

    expect(true)->toBeTrue();
});

it('rejects invalid phone numbers for whatsapp and sms channels', function () {
    $recipient = new Recipient('Bob', '5511-9999');

    $recipient->assertValidForChannel(NotificationChannel::WHATSAPP);
})->throws(InvalidArgumentException::class, 'Número de telefone inválido');

it('rejects empty addresses at construction time', function () {
    new Recipient('Bob', '');
})->throws(InvalidArgumentException::class, 'O endereço do destinatário não pode ser vazio.');
