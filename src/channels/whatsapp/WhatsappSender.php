<?php

namespace Envelope\channels\whatsapp;

use Envelope\composition\Notification;
use Envelope\delivery\DeliveryResult;

interface WhatsappSender
{
    public function send(Notification $notification): DeliveryResult;
}
