<?php

namespace Envelope\channels\email;

use Envelope\composition\Notification;
use Envelope\delivery\DeliveryResult;

interface EmailSender
{
    public function send(Notification $notification): DeliveryResult;
}
