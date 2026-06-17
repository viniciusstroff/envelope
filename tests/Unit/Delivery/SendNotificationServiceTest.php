<?php

use Envelope\composition\Notification;
use Envelope\composition\NotificationChannel;
use Envelope\composition\Recipient;
use Envelope\delivery\DeliveryAttempt;
use Envelope\delivery\DeliveryResult;
use Envelope\delivery\NotificationSender;
use Envelope\delivery\SendNotificationService;

it('returns the result produced by the notification sender', function () {
    $expectedResult = new DeliveryResult([
        new DeliveryAttempt(NotificationChannel::EMAIL, 'alice@example.com', true),
    ]);

    $sender = new class($expectedResult) implements NotificationSender {
        public function __construct(private DeliveryResult $result) {}

        public function send(Notification $notification): DeliveryResult
        {
            return $this->result;
        }
    };

    $service = new SendNotificationService($sender);
    $notification = new Notification(
        subject: 'Assunto',
        message: 'Mensagem',
        recipients: [new Recipient('Alice', 'alice@example.com')]
    );

    expect($service->execute($notification))->toBe($expectedResult);
});
