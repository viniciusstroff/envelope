<?php

use Envelope\composition\EmailMessage;
use Envelope\composition\Notification;
use Envelope\composition\NotificationChannel;
use Envelope\composition\PushMessage;
use Envelope\composition\Recipient;

it('normalizes string channels into enum cases', function () {
    $notification = new Notification(
        subject: 'Assunto',
        message: 'Mensagem',
        recipients: [new Recipient('Alice', 'alice@example.com')],
        channels: ['email']
    );

    expect($notification->channels)->toBe([NotificationChannel::EMAIL]);
});

it('creates fallback payloads from the legacy subject and message', function () {
    $notification = new Notification(
        subject: 'Assunto',
        message: 'Mensagem',
        recipients: [new Recipient('Alice', 'alice@example.com')],
        channels: [NotificationChannel::EMAIL]
    );

    expect($notification->emailMessage())
        ->toBeInstanceOf(EmailMessage::class)
        ->and($notification->emailMessage()->subject)->toBe('Assunto')
        ->and($notification->emailMessage()->body)->toBe('Mensagem');
});

it('uses explicit payloads when provided', function () {
    $pushMessage = new PushMessage('Titulo', 'Corpo', ['key' => 'value']);

    $notification = new Notification(
        subject: 'Assunto',
        message: 'Mensagem',
        recipients: [new Recipient('device', 'push-token')],
        channels: [NotificationChannel::PUSH],
        pushPayload: $pushMessage
    );

    expect($notification->pushMessage())->toBe($pushMessage);
});

it('exposes the channel through each typed message payload', function () {
    expect((new EmailMessage('Assunto', 'Corpo'))->channel())->toBe(NotificationChannel::EMAIL)
        ->and((new PushMessage('Titulo', 'Corpo'))->channel())->toBe(NotificationChannel::PUSH);
});

it('rejects notifications without channels', function () {
    new Notification(
        subject: 'Assunto',
        message: 'Mensagem',
        recipients: [new Recipient('Alice', 'alice@example.com')],
        channels: []
    );
})->throws(InvalidArgumentException::class, 'A notificação deve ter ao menos um canal.');

it('rejects invalid recipients for the selected channel', function () {
    new Notification(
        subject: 'Assunto',
        message: 'Mensagem',
        recipients: [new Recipient('Alice', 'not-an-email')],
        channels: [NotificationChannel::EMAIL]
    );
})->throws(InvalidArgumentException::class, 'Endereço de e-mail inválido');
