<?php

namespace Envelope\channels\sms;

use Envelope\composition\Notification;
use Envelope\delivery\DeliveryResult;

interface SmsSender
{
    public function send(Notification $notification): DeliveryResult;
}
