<?php

use Envelope\channels\email\EmailSender;
use Envelope\channels\whatsapp\WhatsappSender;
use Envelope\composition\Notification;
use Envelope\composition\NotificationChannel;
use Envelope\composition\Recipient;
use Envelope\delivery\DeliveryAttempt;
use Envelope\delivery\DeliveryResult;
use Envelope\delivery\MultiChannelDispatcher;

it('dispatches notifications to every supported configured channel', function () {
    $emailState = (object) ['calls' => 0];
    $whatsappState = (object) ['calls' => 0];

    $emailSender = new class($emailState) implements EmailSender {
        public function __construct(private object $state) {}

        public function send(Notification $notification): DeliveryResult
        {
            $this->state->calls++;

            return new DeliveryResult([
                new DeliveryAttempt(NotificationChannel::EMAIL, 'alice@example.com', true),
            ]);
        }
    };

    $whatsappSender = new class($whatsappState) implements WhatsappSender {
        public function __construct(private object $state) {}

        public function send(Notification $notification): DeliveryResult
        {
            $this->state->calls++;

            return new DeliveryResult([
                new DeliveryAttempt(NotificationChannel::WHATSAPP, '+5511999999999', true),
            ]);
        }
    };

    $sender = new MultiChannelDispatcher($emailSender, $whatsappSender);
    $notification = new Notification(
        subject: 'Assunto',
        message: 'Mensagem',
        recipients: [
            new Recipient('Alice', 'alice@example.com'),
            new Recipient('Bob', '+5511999999999'),
        ],
        channels: [NotificationChannel::EMAIL, NotificationChannel::WHATSAPP]
    );

    $result = $sender->send($notification);

    expect($emailState->calls)->toBe(1)
        ->and($whatsappState->calls)->toBe(1)
        ->and($result->attempts)->toHaveCount(2)
        ->and($result->isSuccessful())->toBeTrue();
});

it('preserves partial failure information across channels', function () {
    $emailSender = new class implements EmailSender {
        public function send(Notification $notification): DeliveryResult
        {
            return new DeliveryResult([
                new DeliveryAttempt(NotificationChannel::EMAIL, 'alice@example.com', true),
            ]);
        }
    };

    $whatsappSender = new class implements WhatsappSender {
        public function send(Notification $notification): DeliveryResult
        {
            return new DeliveryResult([
                new DeliveryAttempt(NotificationChannel::WHATSAPP, '+5511999999999', false, 'provider error'),
            ]);
        }
    };

    $sender = new MultiChannelDispatcher($emailSender, $whatsappSender);
    $notification = new Notification(
        subject: 'Assunto',
        message: 'Mensagem',
        recipients: [
            new Recipient('Alice', 'alice@example.com'),
            new Recipient('Bob', '+5511999999999'),
        ],
        channels: [NotificationChannel::EMAIL, NotificationChannel::WHATSAPP]
    );

    $result = $sender->send($notification);

    expect($result->attempts)->toHaveCount(2)
        ->and($result->isSuccessful())->toBeFalse()
        ->and($result->attempts[1]->error)->toBe('provider error');
});

it('rejects channels that exist in the enum but are not wired yet', function () {
    $emailSender = new class implements EmailSender {
        public function send(Notification $notification): DeliveryResult
        {
            return new DeliveryResult();
        }
    };

    $whatsappSender = new class implements WhatsappSender {
        public function send(Notification $notification): DeliveryResult
        {
            return new DeliveryResult();
        }
    };

    $sender = new MultiChannelDispatcher($emailSender, $whatsappSender);
    $notification = new Notification(
        subject: 'Push title',
        message: 'Push message',
        recipients: [new Recipient('Device', 'push-token')],
        channels: [NotificationChannel::PUSH]
    );

    $sender->send($notification);
})->throws(InvalidArgumentException::class, 'Canal ainda não suportado: push');
