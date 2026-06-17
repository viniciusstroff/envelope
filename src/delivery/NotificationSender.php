<?php

namespace Envelope\delivery;

use Envelope\composition\Notification;

interface NotificationSender
{
    public function send(Notification $notification): DeliveryResult;
}
