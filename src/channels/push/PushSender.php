<?php

namespace Envelope\channels\push;

use Envelope\composition\Notification;
use Envelope\delivery\DeliveryResult;

interface PushSender
{
    public function send(Notification $notification): DeliveryResult;
}
