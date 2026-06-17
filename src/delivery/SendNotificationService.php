<?php

namespace Envelope\delivery;

use Envelope\composition\Notification;

final class SendNotificationService
{
    public function __construct(
        private NotificationSender $notifier
    ) {}

    public function execute(Notification $notification): DeliveryResult
    {
        return $this->notifier->send($notification);
    }
}
